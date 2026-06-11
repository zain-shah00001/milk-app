<?php
// app/Http/Controllers/API/Seller/SupplierController.php

namespace App\Http\Controllers\API\Seller;

use App\Http\Controllers\Controller;
use App\Http\Messages\Profile\ProfileMessages;
use App\Http\Requests\Profile\SupplierCreateRequest;
use App\Http\Requests\Profile\SupplierDetailsRequest;
use App\Http\Requests\Profile\SellerCnicRequest;
use App\Http\Requests\Profile\ProfilePhotoRequest;
use App\Http\Resources\SupplierProfileResource;
use App\Services\SupplierProfileService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected SupplierProfileService $profileService
    ) {}

    // GET — Seller ke sab suppliers
    public function index()
    {
        try {

            $suppliers = $this->profileService->getSellerSuppliers(auth()->id());

            return $this->success(
                SupplierProfileResource::collection($suppliers),
                ProfileMessages::SUPPLIER_LIST_FETCHED
            );

        } catch (\Throwable $e) {

            Log::error('[SupplierController] index failed', [
                'seller_id' => auth()->id(),
                'error'     => $e->getMessage(),
            ]);

            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST — Supplier banao
    public function create(SupplierCreateRequest $request)
    {
        try {

            $profile = $this->profileService->createSupplier(
                auth()->id(),
                $request->validated()
            );

            return $this->success(
                new SupplierProfileResource($profile),
                ProfileMessages::SUPPLIER_CREATED,
                201
            );

        } catch (\Throwable $e) {

            Log::error('[SupplierController] create failed', [
                'seller_id' => auth()->id(),
                'error'     => $e->getMessage(),
            ]);

            return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
        }
    }

    // POST — Step 1: CNIC (Seller supplier ka CNIC upload karta hai)
    public function uploadCnic(SellerCnicRequest $request, int $supplierId)
    {
        try {

            $profile = $this->profileService->uploadCnic($supplierId, [
                'cnic_front'  => $request->file('cnic_front'),
                'cnic_back'   => $request->file('cnic_back'),
                'cnic_number' => $request->input('cnic_number'),
            ]);

            return $this->success(
                new SupplierProfileResource($profile),
                ProfileMessages::SUPPLIER_CNIC_UPLOADED
            );

        } catch (\Exception $e) {
            return $this->handleKycException($e, 'uploadCnic');
        }
    }

    // POST — Step 2: Photo
    public function uploadPhoto(ProfilePhotoRequest $request, int $supplierId)
    {
        try {

            $profile = $this->profileService->uploadPhoto(
                $supplierId,
                $request->file('profile_photo')
            );

            return $this->success(
                new SupplierProfileResource($profile),
                ProfileMessages::SUPPLIER_PHOTO_UPLOADED
            );

        } catch (\Exception $e) {
            return $this->handleKycException($e, 'uploadPhoto');
        }
    }

    // POST — Step 3: Business Details + Auto Approve
    public function saveDetails(SupplierDetailsRequest $request, int $supplierId)
    {
        try {

            $profile = $this->profileService->saveDetails(
                $supplierId,
                $request->validated()
            );

            return $this->success(
                new SupplierProfileResource($profile),
                ProfileMessages::SUPPLIER_KYC_COMPLETED
            );

        } catch (\Exception $e) {
            return $this->handleKycException($e, 'saveDetails');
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
                Log::error("[SupplierController] {$method} failed", [
                    'seller_id' => auth()->id(),
                    'error'     => $e->getMessage(),
                ]);
                return $this->error(ProfileMessages::SOMETHING_WENT_WRONG, 500);
            })(),
        };
    }
}