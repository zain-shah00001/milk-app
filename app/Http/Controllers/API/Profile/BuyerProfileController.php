<?php
// app/Http/Controllers/API/Profile/BuyerProfileController.php

namespace App\Http\Controllers\API\Profile;

use App\Http\Controllers\Controller;
use App\Http\Messages\Profile\ProfileMessages;
use App\Http\Requests\Profile\PersonalInfoRequest;
use App\Http\Requests\Profile\ProfilePhotoRequest;
use App\Http\Resources\BuyerProfileResource;
use App\Services\BuyerProfileService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class BuyerProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected BuyerProfileService $profileService
    ) {}

    // GET /buyer/profile
    public function show()
    {
        try {

            $profile = $this->profileService->getProfile(auth()->id());

            return $this->success(
                new BuyerProfileResource($profile),
                ProfileMessages::PROFILE_FETCHED
            );

        } catch (\Throwable $e) {

            Log::error('[BuyerController] show failed', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
            ]);

            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST /buyer/profile/personal-info
    public function personalInfo(PersonalInfoRequest $request)
    {
        try {

            $profile = $this->profileService->savePersonalInfo(
                auth()->id(),
                $request->validated()
            );

            return $this->success(
                new BuyerProfileResource($profile),
                ProfileMessages::BUYER_PERSONAL_INFO_SAVED
            );

        } catch (\Exception $e) {

            return $this->handleKycException($e, 'personalInfo');
        }
    }

    // POST /buyer/profile/photo
    public function uploadPhoto(ProfilePhotoRequest $request)
    {
        try {

            $profile = $this->profileService->uploadPhoto(
                auth()->id(),
                $request->file('profile_photo')
            );

            return $this->success(
                new BuyerProfileResource($profile),
                ProfileMessages::BUYER_KYC_COMPLETED
            );

        } catch (\Exception $e) {

            return $this->handleKycException($e, 'uploadPhoto');
        }
    }

    // ── Private: Common exception handler ───
    private function handleKycException(\Exception $e, string $method)
    {
        return match($e->getMessage()) {

            'kyc_already_approved'
                => $this->error(ProfileMessages::KYC_ALREADY_APPROVED, 422),

            'step_pending'
                => $this->error(ProfileMessages::STEP_PENDING, 422),

            default => (function () use ($e, $method) {
                Log::error("[BuyerController] {$method} failed", [
                    'user_id' => auth()->id(),
                    'error'   => $e->getMessage(),
                ]);
                return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
            })(),
        };
    }
}