<?php
// app/Http/Requests/Profile/SupplierDetailsRequest.php

namespace App\Http\Requests\Profile;

class SupplierDetailsRequest extends DocumentUploadRequest
{
    protected function documentRules(): array
    {
        return [
            'business_name' => 'required|string|max:150',
            'phone'         => 'required|string|max:20',
            'city'          => 'required|string|max:100',
            'address'       => 'required|string|max:255',
            'country'       => 'nullable|string|max:100',
        ];
    }

    protected function documentMessages(): array
    {
        return [
            'business_name.required' => 'Business name is required.',
            'phone.required'         => 'Phone number is required.',
            'city.required'          => 'City is required.',
            'address.required'       => 'Address is required.',
        ];
    }
}