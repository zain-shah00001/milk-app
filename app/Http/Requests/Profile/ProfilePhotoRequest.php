<?php
// app/Http/Requests/Profile/ProfilePhotoRequest.php
// Buyer + Seller + Delivery — sab ke liye

namespace App\Http\Requests\Profile;

class ProfilePhotoRequest extends DocumentUploadRequest
{
    protected function documentRules(): array
    {
        return [
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    protected function documentMessages(): array
    {
        return [
            'profile_photo.required' => 'Profile photo is required.',
            'profile_photo.image'    => 'File must be an image.',
            'profile_photo.mimes'    => 'Only JPG, JPEG, PNG, WEBP allowed.',
            'profile_photo.max'      => 'Image must not exceed 2MB.',
        ];
    }
}