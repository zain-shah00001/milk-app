<?php
// app/Http/Resources/BuyerProfileResource.php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuyerProfileResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            // Core
            'id'      => $this->id,

            // Step 1
            'phone'   => $this->phone,
            'dob'     => $this->dob?->format('Y-m-d'),
            'city'    => $this->city,
            'address' => $this->address,
            'country' => $this->country,

            // Step 2
            'profile_photo' => $this->profile_photo
                                    ? asset('storage/' . $this->profile_photo)
                                    : null,

            // KYC
            'kyc_status'  => $this->kyc_status,
            'kyc_step'    => $this->kyc_step,
            'kyc_progress'=> $this->kycProgress(),  // e.g. 50%
            'is_kyc_done' => $this->isKycComplete(),
            'next_step'   => $this->nextStep(),      // 'personal_info' | 'profile_photo' | null
        ];
    }
}