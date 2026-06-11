<?php
// app/Services/BuyerProfileService.php

namespace App\Services;

use App\Models\BuyerProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BuyerProfileService
{
    private string $logPrefix = '[BuyerKYC]';
    private string $photoPath  = 'buyers/photos';

    // ══════════════════════════════
    // GET Profile
    // ══════════════════════════════
    public function getProfile(int $userId): BuyerProfile
    {
        try {

            Log::info("{$this->logPrefix} Fetching profile", [
                'user_id' => $userId,
            ]);

            return BuyerProfile::where('user_id', $userId)->firstOrFail();

        } catch (\Throwable $e) {

            Log::error("{$this->logPrefix} Fetch failed", [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    // ══════════════════════════════
    // STEP 1 — Personal Info
    // ══════════════════════════════
    public function savePersonalInfo(int $userId, array $data): BuyerProfile
    {
        Log::info("{$this->logPrefix} Step 1 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $data) {

            $profile = BuyerProfile::where('user_id', $userId)->firstOrFail();

            $this->guardKyc($profile);

            $profile->update([
                'phone'      => $data['phone'],
                'dob'        => $data['dob'],
                'city'       => $data['city'],
                'address'    => $data['address'],
                'country'    => $data['country'] ?? 'Pakistan',
                'kyc_step'   => 1,
                'kyc_status' => 'step1_done',
            ]);

            Log::info("{$this->logPrefix} Step 1 done", ['user_id' => $userId]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // STEP 2 — Photo + Auto Approve
    // ══════════════════════════════
    public function uploadPhoto(int $userId, UploadedFile $photo): BuyerProfile
    {
        Log::info("{$this->logPrefix} Step 2 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $photo) {

            $profile = BuyerProfile::where('user_id', $userId)->firstOrFail();

            $this->guardKyc($profile);
            $this->guardStep($profile, requiredStep: 1);

            // Delete old photo
            $this->deleteOldPhoto($profile);

            // Store new photo
            $path = $photo->store($this->photoPath, 'public');

            $profile->update([
                'profile_photo' => $path,
                'kyc_step'      => 2,
                'kyc_status'    => 'approved',
            ]);

            Log::info("{$this->logPrefix} KYC Approved", [
                'user_id' => $userId,
                'photo'   => $path,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // PRIVATE GUARDS — Reusable
    // ══════════════════════════════

    /**
     * Already approved hai to block karo
     */
    private function guardKyc(BuyerProfile $profile): void
    {
        if ($profile->isKycComplete()) {
            throw new \Exception('kyc_already_approved');
        }
    }

    /**
     * Previous step complete nahi to block karo
     */
    private function guardStep(BuyerProfile $profile, int $requiredStep): void
    {
        if ($profile->kyc_step < $requiredStep) {
            throw new \Exception('step_pending');
        }
    }

    /**
     * Old photo delete karo storage se
     */
    private function deleteOldPhoto(BuyerProfile $profile): void
    {
        if ($profile->profile_photo && Storage::disk('public')->exists($profile->profile_photo)) {
            Storage::disk('public')->delete($profile->profile_photo);

            Log::info("{$this->logPrefix} Old photo deleted", [
                'user_id' => $profile->user_id,
                'path'    => $profile->profile_photo,
            ]);
        }
    }
}