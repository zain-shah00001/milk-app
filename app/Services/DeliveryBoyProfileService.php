<?php
// app/Services/DeliveryBoyProfileService.php

namespace App\Services;

use App\Models\DeliveryBoyProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeliveryBoyProfileService
{
    private string $logPrefix = '[DeliveryKYC]';
    private string $basePath  = 'delivery';

    // ══════════════════════════════
    // GET Profile
    // ══════════════════════════════
    public function getProfile(int $userId): DeliveryBoyProfile
    {
        try {

            Log::info("{$this->logPrefix} Fetching profile", [
                'user_id' => $userId,
            ]);

            return DeliveryBoyProfile::where('user_id', $userId)->firstOrFail();

        } catch (\Throwable $e) {

            Log::error("{$this->logPrefix} Fetch failed", [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    // ══════════════════════════════
    // STEP 1 — CNIC Upload
    // ══════════════════════════════
    public function uploadCnic(int $userId, array $data): DeliveryBoyProfile
    {
        Log::info("{$this->logPrefix} Step 1 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $data) {

            $profile = DeliveryBoyProfile::where('user_id', $userId)->firstOrFail();

            $this->guardApproved($profile);
            $this->guardUnderReview($profile);

            $this->deleteFile($profile->cnic_front);
            $this->deleteFile($profile->cnic_back);

            $profile->update([
                'cnic_front'  => $data['cnic_front']->store("{$this->basePath}/cnic", 'public'),
                'cnic_back'   => $data['cnic_back']->store("{$this->basePath}/cnic", 'public'),
                'cnic_number' => $data['cnic_number'],
                'kyc_step'    => 1,
                'kyc_status'  => 'step1_done',
            ]);

            Log::info("{$this->logPrefix} Step 1 done", ['user_id' => $userId]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // STEP 2 — Profile Photo
    // ══════════════════════════════
    public function uploadPhoto(int $userId, UploadedFile $photo): DeliveryBoyProfile
    {
        Log::info("{$this->logPrefix} Step 2 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $photo) {

            $profile = DeliveryBoyProfile::where('user_id', $userId)->firstOrFail();

            $this->guardApproved($profile);
            $this->guardUnderReview($profile);
            $this->guardStep($profile, 1);

            $this->deleteFile($profile->profile_photo);

            $path = $photo->store("{$this->basePath}/photos", 'public');

            $profile->update([
                'profile_photo' => $path,
                'kyc_step'      => 2,
                'kyc_status'    => 'step2_done',
            ]);

            Log::info("{$this->logPrefix} Step 2 done", ['user_id' => $userId]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // STEP 3 — Personal + Vehicle
    // ══════════════════════════════
    public function saveDetails(int $userId, array $data): DeliveryBoyProfile
    {
        Log::info("{$this->logPrefix} Step 3 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $data) {

            $profile = DeliveryBoyProfile::where('user_id', $userId)->firstOrFail();

            $this->guardApproved($profile);
            $this->guardUnderReview($profile);
            $this->guardStep($profile, 2);

            $profile->update([
                'phone'         => $data['phone'],
                'dob'           => $data['dob'],
                'city'          => $data['city'],
                'address'       => $data['address'],
                'country'       => $data['country'] ?? 'Pakistan',
                'vehicle_type'  => $data['vehicle_type'],
                'vehicle_plate' => $data['vehicle_plate'],
                'kyc_step'      => 3,
                'kyc_status'    => 'step3_done',
            ]);

            Log::info("{$this->logPrefix} Step 3 done", ['user_id' => $userId]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // STEP 4 — License + Submit
    // ══════════════════════════════
    public function uploadLicense(int $userId, array $data): DeliveryBoyProfile
    {
        Log::info("{$this->logPrefix} Step 4 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $data) {

            $profile = DeliveryBoyProfile::where('user_id', $userId)->firstOrFail();

            $this->guardApproved($profile);
            $this->guardUnderReview($profile);
            $this->guardStep($profile, 3);

            $this->deleteFile($profile->license_front);
            $this->deleteFile($profile->license_back);

            $profile->update([
                'license_front'  => $data['license_front']->store("{$this->basePath}/license", 'public'),
                'license_back'   => $data['license_back']->store("{$this->basePath}/license", 'public'),
                'license_number' => $data['license_number'],
                'submitted'      => true,
                'submitted_at'   => now(),
                'kyc_step'       => 4,
                'kyc_status'     => 'under_review',
            ]);

            Log::info("{$this->logPrefix} Submitted for seller review", [
                'user_id' => $userId,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // SELLER — Approve
    // ══════════════════════════════
    public function approve(int $profileId, int $sellerId): DeliveryBoyProfile
    {
        Log::info("{$this->logPrefix} Seller approving", [
            'profile_id' => $profileId,
            'seller_id'  => $sellerId,
        ]);

        return DB::transaction(function () use ($profileId, $sellerId) {

            $profile = DeliveryBoyProfile::findOrFail($profileId);

            if (!$profile->isUnderReview()) {
                throw new \Exception('not_under_review');
            }

            $profile->update([
                'kyc_status'  => 'approved',
                'reviewed_by' => $sellerId,
                'reviewed_at' => now(),
            ]);

            Log::info("{$this->logPrefix} Delivery boy approved", [
                'profile_id' => $profileId,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // SELLER — Reject
    // ══════════════════════════════
    public function reject(int $profileId, int $sellerId, string $reason): DeliveryBoyProfile
    {
        Log::info("{$this->logPrefix} Seller rejecting", [
            'profile_id' => $profileId,
            'seller_id'  => $sellerId,
        ]);

        return DB::transaction(function () use ($profileId, $sellerId, $reason) {

            $profile = DeliveryBoyProfile::findOrFail($profileId);

            if (!$profile->isUnderReview()) {
                throw new \Exception('not_under_review');
            }

            $profile->update([
                'kyc_status'       => 'rejected',
                'rejection_reason' => $reason,
                'reviewed_by'      => $sellerId,
                'reviewed_at'      => now(),
                'kyc_step'         => 0,
                'submitted'        => false,
            ]);

            Log::info("{$this->logPrefix} Delivery boy rejected", [
                'profile_id' => $profileId,
                'reason'     => $reason,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // PRIVATE GUARDS
    // ══════════════════════════════
    private function guardApproved(DeliveryBoyProfile $profile): void
    {
        if ($profile->isKycComplete()) {
            throw new \Exception('kyc_already_approved');
        }
    }

    private function guardUnderReview(DeliveryBoyProfile $profile): void
    {
        if ($profile->isUnderReview()) {
            throw new \Exception('kyc_under_review');
        }
    }

    private function guardStep(DeliveryBoyProfile $profile, int $requiredStep): void
    {
        if ($profile->kyc_step < $requiredStep) {
            throw new \Exception('step_pending');
        }
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);

            Log::info("{$this->logPrefix} File deleted", [
                'path' => $path,
            ]);
        }
    }
}