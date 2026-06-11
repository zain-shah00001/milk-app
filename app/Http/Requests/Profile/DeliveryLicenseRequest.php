<?php
// app/Http/Requests/Profile/DeliveryLicenseRequest.php

namespace App\Http\Requests\Profile;

class DeliveryLicenseRequest extends DocumentUploadRequest
{
    protected function documentRules(): array
    {
        return [
            'license_front'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'license_back'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'license_number' => 'required|string|max:30',
        ];
    }

    protected function documentMessages(): array
    {
        return [
            'license_front.required'  => 'License front image is required.',
            'license_front.image'     => 'License front must be an image.',
            'license_front.max'       => 'License front must not exceed 2MB.',
            'license_back.required'   => 'License back image is required.',
            'license_back.image'      => 'License back must be an image.',
            'license_back.max'        => 'License back must not exceed 2MB.',
            'license_number.required' => 'License number is required.',
        ];
    }
}