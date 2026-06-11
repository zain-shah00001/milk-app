<?php
// app/Http/Resources/DeliveryBoyProfileResource.php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryBoyProfileResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            // Core
            'id' => $this->id,

            // Step 1 — CNIC
            'cnic_front'  => $this->cnic_front
                                ? asset('storage/' . $this->cnic_front) : null,
            'cnic_back'   => $this->cnic_back
                                ? asset('storage/' . $this->cnic_back) : null,
            'cnic_number' => $this->cnic_number,

            // Step 2 — Photo
            'profile_photo' => $this->profile_photo
                                ? asset('storage/' . $this->profile_photo) : null,

            // Step 3 — Personal + Vehicle
            'phone'         => $this->phone,
            'dob'           => $this->dob?->format('Y-m-d'),
            'city'          => $this->city,
            'address'       => $this->address,
            'country'       => $this->country,
            'vehicle_type'  => $this->vehicle_type,
            'vehicle_plate' => $this->vehicle_plate,

            // Step 4 — License
            'license_front'  => $this->license_front
                                ? asset('storage/' . $this->license_front) : null,
            'license_back'   => $this->license_back
                                ? asset('storage/' . $this->license_back) : null,
            'license_number' => $this->license_number,

            // Submit
            'submitted'    => $this->submitted,
            'submitted_at' => $this->submitted_at?->toDateTimeString(),

            // KYC
            'kyc_status'       => $this->kyc_status,
            'kyc_step'         => $this->kyc_step,
            'kyc_progress'     => $this->kycProgress(),
            'is_kyc_done'      => $this->isKycComplete(),
            'is_under_review'  => $this->isUnderReview(),
            'is_rejected'      => $this->isRejected(),
            'rejection_reason' => $this->rejection_reason,
            'next_step'        => $this->nextStep(),

            // Extra
            'availability_status' => $this->availability_status,
            'wallet_balance'      => $this->wallet_balance,
        ];
    }
}