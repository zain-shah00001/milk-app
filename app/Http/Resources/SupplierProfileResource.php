<?php
// app/Http/Resources/SupplierProfileResource.php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SupplierProfileResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            // Core
            'id'        => $this->id,
            'seller_id' => $this->seller_id,

            // Step 1 — CNIC
            'cnic_front'  => $this->cnic_front
                                ? asset('storage/' . $this->cnic_front) : null,
            'cnic_back'   => $this->cnic_back
                                ? asset('storage/' . $this->cnic_back) : null,
            'cnic_number' => $this->cnic_number,

            // Step 2 — Photo
            'profile_photo' => $this->profile_photo
                                ? asset('storage/' . $this->profile_photo) : null,

            // Step 3 — Business Details
            'business_name' => $this->business_name,
            'phone'         => $this->phone,
            'city'          => $this->city,
            'address'       => $this->address,
            'country'       => $this->country,

            // KYC
            'kyc_status'  => $this->kyc_status,
            'kyc_step'    => $this->kyc_step,
            'kyc_progress'=> $this->kycProgress(),
            'is_kyc_done' => $this->isKycComplete(),
            'next_step'   => $this->nextStep(),
        ];
    }
}