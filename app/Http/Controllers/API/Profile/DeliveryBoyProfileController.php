<?php
// app/Http/Controllers/API/Profile/DeliveryBoyProfileController.php

namespace App\Http\Controllers\API\Profile;

use App\Http\Controllers\Controller;
use App\Http\Messages\Profile\ProfileMessages;
use App\Http\Requests\Profile\SellerCnicRequest;
use App\Http\Requests\Profile\ProfilePhotoRequest;
use App\Http\Requests\Profile\DeliveryDetailsRequest;
use App\Http\Requests\Profile\DeliveryLicenseRequest;
use App\Http\Resources\DeliveryBoyProfileResource;
use App\Services\DeliveryBoyProfileService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class DeliveryBoyProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected DeliveryBoyProfileService $profileService
    ) {}

    // GET /delivery/profile
    public function show()
    {
        try {

            $profile = $this->profileService->getProfile(auth()->id());

            return $this->success(
                new DeliveryBoyProfileResource($profile),
                ProfileMessages::PROFILE_FETCHED
            );

        } catch (\Throwable $e) {

            Log::error('[DeliveryController] show failed', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
            ]);

            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST /delivery/profile/cnic — Step 1
    public function uploadCnic(SellerCnicRequest $request)
    {
        try {

            $profile = $this->profileService->uploadCnic(auth()->id(), [
                'cnic_front'  => $request->file('cnic_front'),
                'cnic_back'   => $request->file('cnic_back'),
                'cnic_number' => $request->input('cnic_number'),
            ]);

            return $this->success(
                new DeliveryBoyProfileResource($profile),
                ProfileMessages::DELIVERY_CNIC_UPLOADED
            );

        } catch (\Exception $e) {
            return $this->handleKycException($e, 'uploadCnic');
        }
    }

    // POST /delivery/profile/photo — Step 2
    public function uploadPhoto(ProfilePhotoRequest $request)
    {
        try {

            $profile = $this->profileService->uploadPhoto(
                auth()->id(),
                $request->file('profile_photo')
            );

            return $this->success(
                new DeliveryBoyProfileResource($profile),
                ProfileMessages::DELIVERY_PHOTO_UPLOADED
            );

        } catch (\Exception $e) {
            return $this->handleKycException($e, 'uploadPhoto');
        }
    }

    // POST /delivery/profile/details — Step 3
    public function saveDetails(DeliveryDetailsRequest $request)
    {
        try {

            $profile = $this->profileService->saveDetails(
                auth()->id(),
                $request->validated()
            );

            return $this->success(
                new DeliveryBoyProfileResource($profile),
                ProfileMessages::DELIVERY_DETAILS_SAVED
            );

        } catch (\Exception $e) {
            return $this->handleKycException($e, 'saveDetails');
        }
    }

    // POST /delivery/profile/license — Step 4 + Submit
    public function uploadLicense(DeliveryLicenseRequest $request)
    {
        try {

            $profile = $this->profileService->uploadLicense(auth()->id(), [
                'license_front'  => $request->file('license_front'),
                'license_back'   => $request->file('license_back'),
                'license_number' => $request->input('license_number'),
            ]);

            return $this->success(
                new DeliveryBoyProfileResource($profile),
                ProfileMessages::DELIVERY_KYC_SUBMITTED
            );

        } catch (\Exception $e) {
            return $this->handleKycException($e, 'uploadLicense');
        }
    }

    // ── Private: Common exception handler ───
    private function handleKycException(\Exception $e, string $method)
    {
        return match($e->getMessage()) {

            'kyc_already_approved'
                => $this->error(ProfileMessages::KYC_ALREADY_APPROVED, 422),

            'kyc_under_review'
                => $this->error(ProfileMessages::DELIVERY_UNDER_REVIEW, 422),

            'step_pending'
                => $this->error(ProfileMessages::STEP_PENDING, 422),

            default => (function () use ($e, $method) {
                Log::error("[DeliveryController] {$method} failed", [
                    'user_id' => auth()->id(),
                    'error'   => $e->getMessage(),
                ]);
                return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
            })(),
        };
    }
}