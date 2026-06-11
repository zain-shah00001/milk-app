<?php
// app/Http/Controllers/API/Admin/SellerKycAdminController.php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Http\Messages\Profile\ProfileMessages;
use App\Http\Resources\SellerProfileResource;
use App\Models\SellerProfile;
use App\Services\SellerProfileService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SellerKycAdminController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected SellerProfileService $profileService
    ) {}

    // GET — Pending sellers list
    public function pendingList()
    {
        try {
            $sellers = SellerProfile::where('kyc_status', 'under_review')
                ->with('user')
                ->latest()
                ->get();

            return $this->success(
                SellerProfileResource::collection($sellers),
                'Pending sellers fetched.'
            );

        } catch (\Throwable $e) {
            Log::error('[AdminSellerKyc] pendingList failed', [
                'error' => $e->getMessage(),
            ]);
            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST — Approve seller
    public function approve(int $id)
    {
        try {
            $profile = $this->profileService->approve($id, auth()->id());

            return $this->success(
                new SellerProfileResource($profile),
                ProfileMessages::SELLER_KYC_APPROVED
            );

        } catch (\Exception $e) {
            if ($e->getMessage() === 'not_under_review') {
                return $this->error('This profile is not under review.', 422);
            }
            Log::error('[AdminSellerKyc] approve failed', [
                'error' => $e->getMessage(),
            ]);
            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST — Reject seller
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
                new SellerProfileResource($profile),
                ProfileMessages::SELLER_KYC_REJECTED
            );

        } catch (\Exception $e) {
            if ($e->getMessage() === 'not_under_review') {
                return $this->error('This profile is not under review.', 422);
            }
            Log::error('[AdminSellerKyc] reject failed', [
                'error' => $e->getMessage(),
            ]);
            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }
}