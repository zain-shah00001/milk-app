<?php
// app/Http/Resources/SellerProfileResource.php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SellerProfileResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'      => $this->id,

            // Step 1 — CNIC
            'cnic_front'  => $this->cnic_front
                ? asset('storage/' . $this->cnic_front) : null,
            'cnic_back'   => $this->cnic_back
                ? asset('storage/' . $this->cnic_back) : null,
            'cnic_number' => $this->cnic_number,

            // Step 2 — Photo
            'profile_photo' => $this->profile_photo
                ? asset('storage/' . $this->profile_photo) : null,

            // Step 3 — Details
            'phone'   => $this->phone,
            'dob'     => $this->dob?->format('Y-m-d'),
            'city'    => $this->city,
            'address' => $this->address,
            'country' => $this->country,

            // Step 4 — Submit
            'submitted'    => $this->submitted,
            'submitted_at' => $this->submitted_at?->toDateTimeString(),

            // KYC Info
            'kyc_status'       => $this->kyc_status,
            'kyc_step'         => $this->kyc_step,
            'kyc_progress'     => $this->kycProgress(),
            'is_kyc_done'      => $this->isKycComplete(),
            'is_under_review'  => $this->isUnderReview(),
            'is_rejected'      => $this->isRejected(),
            'rejection_reason' => $this->rejection_reason,
            'next_step'        => $this->nextStep(),

            // Admin
            'reviewed_at' => $this->reviewed_at?->toDateTimeString(),
        ];
    }
}