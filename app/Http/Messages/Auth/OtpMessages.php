<?php
namespace App\Http\Messages\Auth;

class OtpMessages
{
    public static function rules(): array
    {
        return [
            'email.required' => 'Email address is required.',
            'email.email'    => 'Please enter a valid email address.',
            'email.exists'   => 'No account found with this email.',
            'otp.required'   => 'OTP is required.',
            'otp.size'       => 'OTP must be exactly 6 digits.',
            'otp.string'     => 'Invalid OTP format.',
        ];
    }
}