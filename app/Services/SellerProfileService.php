<?php
// app/Services/SellerProfileService.php

namespace App\Services;

use App\Models\SellerProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SellerProfileService
{
    private string $logPrefix = '[SellerKYC]';
    private string $basePath  = 'sellers';

    // ══════════════════════════════
    // GET
    // ══════════════════════════════
    public function getProfile(int $userId): SellerProfile
    {
        Log::info("{$this->logPrefix} Fetching profile", [
            'user_id' => $userId,
        ]);

        return SellerProfile::where('user_id', $userId)->firstOrFail();
    }

    // ══════════════════════════════
    // STEP 1 — CNIC Upload
    // ══════════════════════════════
    public function uploadCnic(int $userId, array $data): SellerProfile
    {
        Log::info("{$this->logPrefix} Step 1 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $data) {

            $profile = SellerProfile::where('user_id', $userId)->firstOrFail();

            $this->guardApproved($profile);
            $this->guardUnderReview($profile);

            // Old files delete
            $this->deleteFile($profile->cnic_front);
            $this->deleteFile($profile->cnic_back);

            // Store new
            $frontPath = $data['cnic_front']->store("{$this->basePath}/cnic", 'public');
            $backPath  = $data['cnic_back']->store("{$this->basePath}/cnic", 'public');

            $profile->update([
                'cnic_front'  => $frontPath,
                'cnic_back'   => $backPath,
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
    public function uploadPhoto(int $userId, UploadedFile $photo): SellerProfile
    {
        Log::info("{$this->logPrefix} Step 2 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $photo) {

            $profile = SellerProfile::where('user_id', $userId)->firstOrFail();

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
    // STEP 3 — Personal Details
    // ══════════════════════════════
    public function saveDetails(int $userId, array $data): SellerProfile
    {
        Log::info("{$this->logPrefix} Step 3 start", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId, $data) {

            $profile = SellerProfile::where('user_id', $userId)->firstOrFail();

            $this->guardApproved($profile);
            $this->guardUnderReview($profile);
            $this->guardStep($profile, 2);

            $profile->update([
                'phone'      => $data['phone'],
                'dob'        => $data['dob'],
                'city'       => $data['city'],
                'address'    => $data['address'],
                'country'    => $data['country'] ?? 'Pakistan',
                'kyc_step'   => 3,
                'kyc_status' => 'step3_done',
            ]);

            Log::info("{$this->logPrefix} Step 3 done", ['user_id' => $userId]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // STEP 4 — Submit for Review
    // ══════════════════════════════
    public function submitForReview(int $userId): SellerProfile
    {
        Log::info("{$this->logPrefix} Step 4 — submitting", ['user_id' => $userId]);

        return DB::transaction(function () use ($userId) {

            $profile = SellerProfile::where('user_id', $userId)->firstOrFail();

            $this->guardApproved($profile);
            $this->guardUnderReview($profile);
            $this->guardStep($profile, 3);

            $profile->update([
                'submitted'    => true,
                'submitted_at' => now(),
                'kyc_step'     => 4,
                'kyc_status'   => 'under_review',
            ]);

            Log::info("{$this->logPrefix} Submitted for review", [
                'user_id' => $userId,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // ADMIN — Approve
    // ══════════════════════════════
    public function approve(int $profileId, int $adminId): SellerProfile
    {
        Log::info("{$this->logPrefix} Admin approving", [
            'profile_id' => $profileId,
            'admin_id'   => $adminId,
        ]);

        return DB::transaction(function () use ($profileId, $adminId) {

            $profile = SellerProfile::findOrFail($profileId);

            if (!$profile->isUnderReview()) {
                throw new \Exception('not_under_review');
            }

            $profile->update([
                'kyc_status'  => 'approved',
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);

            Log::info("{$this->logPrefix} Seller approved", [
                'profile_id' => $profileId,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // ADMIN — Reject
    // ══════════════════════════════
    public function reject(int $profileId, int $adminId, string $reason): SellerProfile
    {
        Log::info("{$this->logPrefix} Admin rejecting", [
            'profile_id' => $profileId,
            'admin_id'   => $adminId,
        ]);

        return DB::transaction(function () use ($profileId, $adminId, $reason) {

            $profile = SellerProfile::findOrFail($profileId);

            if (!$profile->isUnderReview()) {
                throw new \Exception('not_under_review');
            }

            $profile->update([
                'kyc_status'       => 'rejected',
                'rejection_reason' => $reason,
                'reviewed_by'      => $adminId,
                'reviewed_at'      => now(),
                'kyc_step'         => 0,
                'submitted'        => false,
            ]);

            Log::info("{$this->logPrefix} Seller rejected", [
                'profile_id' => $profileId,
                'reason'     => $reason,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // PRIVATE GUARDS
    // ══════════════════════════════
    private function guardApproved(SellerProfile $profile): void
    {
        if ($profile->isKycComplete()) {
            throw new \Exception('kyc_already_approved');
        }
    }

    private function guardUnderReview(SellerProfile $profile): void
    {
        if ($profile->isUnderReview()) {
            throw new \Exception('kyc_under_review');
        }
    }

    private function guardStep(SellerProfile $profile, int $required): void
    {
        if ($profile->kyc_step < $required) {
            throw new \Exception('step_pending');
        }
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            Log::info("{$this->logPrefix} File deleted", ['path' => $path]);
        }
    }
}