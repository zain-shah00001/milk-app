<?php
namespace App\Http\Messages\Buyer;

class KycMessages
{
    public static function rules(): array
    {
        return [
            'phone.required'            => 'Phone number is required.',
            'phone.max'                 => 'Phone number is too long.',
            'delivery_address.required' => 'Delivery address is required.',
            'city.required'             => 'City is required.',
            'address_lat.numeric'       => 'Invalid latitude value.',
            'address_lng.numeric'       => 'Invalid longitude value.',
        ];
    }
}