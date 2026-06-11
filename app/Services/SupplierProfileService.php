<?php
// app/Services/SupplierProfileService.php

namespace App\Services;

use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SupplierProfileService
{
    private string $logPrefix = '[SupplierKYC]';
    private string $basePath  = 'suppliers';

    // ══════════════════════════════
    // Seller — Supplier banata hai
    // ══════════════════════════════
    public function createSupplier(int $sellerId, array $data): SupplierProfile
    {
        Log::info("{$this->logPrefix} Creating supplier", [
            'seller_id' => $sellerId,
        ]);

        return DB::transaction(function () use ($sellerId, $data) {

            // User banao
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'status'   => 'active',
                'email_verified_at' => now(), // Seller ne banaya — auto verify
            ]);

            $user->assignRole('supplier');

            // Profile banao — seller_id attach
            $profile = SupplierProfile::create([
                'user_id'   => $user->id,
                'seller_id' => $sellerId,
                'phone'     => $data['phone'] ?? null,
                'kyc_status'=> 'pending',
                'kyc_step'  => 0,
            ]);

            Log::info("{$this->logPrefix} Supplier created", [
                'supplier_id' => $user->id,
                'seller_id'   => $sellerId,
            ]);

            return $profile->fresh();
        });
    }

    // ══════════════════════════════
    // GET Profile
    // ══════════════════════════════
    public function getProfile(int $userId): SupplierProfile
    {
        try {

            Log::info("{$this->logPrefix} Fetching profile", [
                'user_id' => $userId,
            ]);

            return SupplierProfile::where('user_id', $userId)->firstOrFail();

        } catch (\Throwable $e) {

            Log::error("{$this->logPrefix} Fetch failed", [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    // ══════════════════════════════
    // GET — Seller ke suppliers
    // ══════════════════════════════
    public function getSellerSuppliers(int $sellerId)
    {
        return SupplierProfile::where('seller_id', $sellerId)
            ->with('user')
            ->latest()
            ->get();
    }

    // ══════════════════════════════
    // STEP 1 — CNIC Upload
    // ══════════════════════════════
    // STEP 1 — CNIC
public function uploadCnic(int $profileId, array $data): SupplierProfile
{
    Log::info("{$this->logPrefix} Step 1 start", ['profile_id' => $profileId]);

    return DB::transaction(function () use ($profileId, $data) {

        $profile = SupplierProfile::findOrFail($profileId); // ← fix

        $this->guardApproved($profile);

        $this->deleteFile($profile->cnic_front);
        $this->deleteFile($profile->cnic_back);

        $profile->update([
            'cnic_front'  => $data['cnic_front']->store("{$this->basePath}/cnic", 'public'),
            'cnic_back'   => $data['cnic_back']->store("{$this->basePath}/cnic", 'public'),
            'cnic_number' => $data['cnic_number'],
            'kyc_step'    => 1,
            'kyc_status'  => 'step1_done',
        ]);

        Log::info("{$this->logPrefix} Step 1 done", ['profile_id' => $profileId]);

        return $profile->fresh();
    });
}

// STEP 2 — Photo
public function uploadPhoto(int $profileId, UploadedFile $photo): SupplierProfile
{
    Log::info("{$this->logPrefix} Step 2 start", ['profile_id' => $profileId]);

    return DB::transaction(function () use ($profileId, $photo) {

        $profile = SupplierProfile::findOrFail($profileId); // ← fix

        $this->guardApproved($profile);
        $this->guardStep($profile, 1);

        $this->deleteFile($profile->profile_photo);

        $path = $photo->store("{$this->basePath}/photos", 'public');

        $profile->update([
            'profile_photo' => $path,
            'kyc_step'      => 2,
            'kyc_status'    => 'step2_done',
        ]);

        Log::info("{$this->logPrefix} Step 2 done", ['profile_id' => $profileId]);

        return $profile->fresh();
    });
}

// STEP 3 — Business Details
public function saveDetails(int $profileId, array $data): SupplierProfile
{
    Log::info("{$this->logPrefix} Step 3 start", ['profile_id' => $profileId]);

    return DB::transaction(function () use ($profileId, $data) {

        $profile = SupplierProfile::findOrFail($profileId); // ← fix

        $this->guardApproved($profile);
        $this->guardStep($profile, 2);

        $profile->update([
            'business_name' => $data['business_name'],
            'phone'         => $data['phone'],
            'city'          => $data['city'],
            'address'       => $data['address'],
            'country'       => $data['country'] ?? 'Pakistan',
            'kyc_step'      => 3,
            'kyc_status'    => 'approved',
        ]);

        Log::info("{$this->logPrefix} KYC Auto Approved", [
            'profile_id' => $profileId,
        ]);

        return $profile->fresh();
    });
}
    // ══════════════════════════════
    // PRIVATE GUARDS
    // ══════════════════════════════
    private function guardApproved(SupplierProfile $profile): void
    {
        if ($profile->isKycComplete()) {
            throw new \Exception('kyc_already_approved');
        }
    }

    private function guardStep(SupplierProfile $profile, int $requiredStep): void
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