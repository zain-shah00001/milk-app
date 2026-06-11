<?php
namespace App\Http\Requests\Seller;

use App\Http\Requests\BaseRequest;
use App\Http\Messages\Seller\KycMessages;

class KycRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'phone'              => 'required|string|max:20',
            'business_name'      => 'required|string|max:150',
            'business_address'   => 'required|string|max:255',
            'city'               => 'required|string|max:100',
            'outlet_picture'     => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'delivery_radius_km' => 'nullable|numeric|min:1|max:50',
            'business_lat'       => 'nullable|numeric|between:-90,90',
            'business_lng'       => 'nullable|numeric|between:-180,180',
        ];
    }

    public function messages(): array
    {
        return KycMessages::rules();
    }
}