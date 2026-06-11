<?php
// app/Http/Requests/Profile/SellerCnicRequest.php

namespace App\Http\Requests\Profile;

class SellerCnicRequest extends DocumentUploadRequest
{
    protected function documentRules(): array
    {
        return [
            'cnic_front' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
            'cnic_back' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
            'cnic_number' => [
                'required',
                'string',
                'regex:/^\d{5}-\d{7}-\d{1}$/',
            ],
        ];
    }

    protected function documentMessages(): array
    {
        return [
            'cnic_front.required'  => 'CNIC front image is required.',
            'cnic_front.image'     => 'CNIC front must be an image.',
            'cnic_front.max'       => 'CNIC front must not exceed 2MB.',
            'cnic_back.required'   => 'CNIC back image is required.',
            'cnic_back.image'      => 'CNIC back must be an image.',
            'cnic_back.max'        => 'CNIC back must not exceed 2MB.',
            'cnic_number.required' => 'CNIC number is required.',
            'cnic_number.regex'    => 'CNIC format must be: 12345-1234567-1',
        ];
    }
}