<?php
namespace App\Http\Requests\Buyer;

use App\Http\Requests\BaseRequest;
use App\Http\Messages\Buyer\KycMessages;

class KycRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'phone'            => 'required|string|max:20',
            'delivery_address' => 'required|string|max:255',
            'city'             => 'required|string|max:100',
            'address_lat'      => 'nullable|numeric|between:-90,90',
            'address_lng'      => 'nullable|numeric|between:-180,180',
        ];
    }

    public function messages(): array
    {
        return KycMessages::rules();
    }
}