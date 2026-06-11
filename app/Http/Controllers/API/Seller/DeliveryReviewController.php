<?php
// app/Http/Controllers/API/Seller/DeliveryReviewController.php

namespace App\Http\Controllers\API\Seller;

use App\Http\Controllers\Controller;
use App\Http\Messages\Profile\ProfileMessages;
use App\Http\Resources\DeliveryBoyProfileResource;
use App\Models\DeliveryBoyProfile;
use App\Services\DeliveryBoyProfileService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeliveryReviewController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected DeliveryBoyProfileService $profileService
    ) {}

    // GET — Pending list
    public function pendingList()
    {
        try {

            $profiles = DeliveryBoyProfile::where('kyc_status', 'under_review')
                ->with('user')
                ->latest()
                ->get();

            return $this->success(
                DeliveryBoyProfileResource::collection($profiles),
                'Pending delivery boys fetched.'
            );

        } catch (\Throwable $e) {

            Log::error('[DeliveryReview] pendingList failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST — Approve
    public function approve(int $id)
    {
        try {

            $profile = $this->profileService->approve($id, auth()->id());

            return $this->success(
                new DeliveryBoyProfileResource($profile),
                ProfileMessages::DELIVERY_KYC_APPROVED
            );

        } catch (\Exception $e) {

            if ($e->getMessage() === 'not_under_review') {
                return $this->error('This profile is not under review.', 422);
            }

            Log::error('[DeliveryReview] approve failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST — Reject
    public function reject(Request $request, int $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        try {

            $profile = $this->profileService->reject(
                $id,
                auth()->id(),
                $request->reason
            );

            return $this->success(
                new DeliveryBoyProfileResource($profile),
                ProfileMessages::DELIVERY_KYC_REJECTED
            );

        } catch (\Exception $e) {

            if ($e->getMessage() === 'not_under_review') {
                return $this->error('This profile is not under review.', 422);
            }

            Log::error('[DeliveryReview] reject failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }
}