<?php
namespace App\Http\Messages\Seller;

class KycMessages
{
    public static function rules(): array
    {
        return [
            'phone.required'            => 'Phone number is required.',
            'business_name.required'    => 'Business name is required.',
            'business_address.required' => 'Business address is required.',
            'city.required'             => 'City is required.',
            'outlet_picture.required'   => 'Outlet picture is required.',
            'outlet_picture.image'      => 'Outlet picture must be an image.',
            'outlet_picture.mimes'      => 'Allowed formats: jpg, jpeg, png.',
            'outlet_picture.max'        => 'Image size cannot exceed 2MB.',
            'delivery_radius_km.numeric'=> 'Delivery radius must be a number.',
            'delivery_radius_km.min'    => 'Minimum delivery radius is 1 km.',
            'delivery_radius_km.max'    => 'Maximum delivery radius is 50 km.',
        ];
    }
}