<?php
// app/Http/Controllers/API/Profile/SellerProfileController.php

namespace App\Http\Controllers\API\Profile;

use App\Http\Controllers\Controller;
use App\Http\Messages\Profile\ProfileMessages;
use App\Http\Requests\Profile\SellerCnicRequest;
use App\Http\Requests\Profile\ProfilePhotoRequest;
use App\Http\Requests\Profile\PersonalInfoRequest;
use App\Http\Resources\SellerProfileResource;
use App\Services\SellerProfileService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class SellerProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected SellerProfileService $profileService
    ) {}

    // GET /seller/profile
    public function show()
    {
        try {
            $profile = $this->profileService->getProfile(auth()->id());

            return $this->success(
                new SellerProfileResource($profile),
                ProfileMessages::PROFILE_FETCHED
            );

        } catch (\Throwable $e) {
            Log::error('[SellerController] show failed', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
            ]);
            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST /seller/profile/cnic  — Step 1
    public function uploadCnic(SellerCnicRequest $request)
    {
        try {
            $profile = $this->profileService->uploadCnic(auth()->id(), [
                'cnic_front'  => $request->file('cnic_front'),
                'cnic_back'   => $request->file('cnic_back'),
                'cnic_number' => $request->input('cnic_number'),
            ]);

            return $this->success(
                new SellerProfileResource($profile),
                ProfileMessages::SELLER_CNIC_UPLOADED
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'uploadCnic');
        }
    }

    // POST /seller/profile/photo  — Step 2
    public function uploadPhoto(ProfilePhotoRequest $request)
    {
        try {
            $profile = $this->profileService->uploadPhoto(
                auth()->id(),
                $request->file('profile_photo')
            );

            return $this->success(
                new SellerProfileResource($profile),
                ProfileMessages::SELLER_PHOTO_UPLOADED
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'uploadPhoto');
        }
    }

    // POST /seller/profile/details  — Step 3
    public function saveDetails(PersonalInfoRequest $request)
    {
        try {
            $profile = $this->profileService->saveDetails(
                auth()->id(),
                $request->validated()
            );

            return $this->success(
                new SellerProfileResource($profile),
                ProfileMessages::SELLER_DETAILS_SAVED
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'saveDetails');
        }
    }

    // POST /seller/profile/submit  — Step 4
    public function submitForReview()
    {
        try {
            $profile = $this->profileService->submitForReview(auth()->id());

            return $this->success(
                new SellerProfileResource($profile),
                ProfileMessages::SELLER_KYC_SUBMITTED
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'submitForReview');
        }
    }

    // ── Private exception handler ───────────────
    private function handleException(\Exception $e, string $method)
    {
        return match($e->getMessage()) {
            'kyc_already_approved'
                => $this->error(ProfileMessages::KYC_ALREADY_APPROVED, 422),
            'kyc_under_review'
                => $this->error(ProfileMessages::SELLER_UNDER_REVIEW, 422),
            'step_pending'
                => $this->error(ProfileMessages::STEP_PENDING, 422),
            default => (function () use ($e, $method) {
                Log::error("[SellerController] {$method} failed", [
                    'user_id' => auth()->id(),
                    'error'   => $e->getMessage(),
                ]);
                return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
            })(),
        };
    }
}