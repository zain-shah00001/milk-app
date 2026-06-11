<?php
// app/Http/Requests/Profile/DeliveryDetailsRequest.php

namespace App\Http\Requests\Profile;

class DeliveryDetailsRequest extends DocumentUploadRequest
{
    protected function documentRules(): array
    {
        return [
            'phone'         => 'required|string|max:20',
            'dob'           => 'required|date|before:-18 years',
            'city'          => 'required|string|max:100',
            'address'       => 'required|string|max:255',
            'country'       => 'nullable|string|max:100',
            'vehicle_type'  => 'required|in:bike,bicycle,car,van',
            'vehicle_plate' => 'required|string|max:20',
        ];
    }

    protected function documentMessages(): array
    {
        return [
            'dob.before'             => 'You must be at least 18 years old.',
            'phone.required'         => 'Phone number is required.',
            'city.required'          => 'City is required.',
            'address.required'       => 'Address is required.',
            'vehicle_type.required'  => 'Vehicle type is required.',
            'vehicle_type.in'        => 'Vehicle type must be: bike, bicycle, car or van.',
            'vehicle_plate.required' => 'Vehicle plate number is required.',
        ];
    }
}