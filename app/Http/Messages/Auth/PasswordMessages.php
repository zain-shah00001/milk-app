<?php
namespace App\Http\Messages\Auth;

class PasswordMessages
{
    public static function forgot(): array
    {
        return [
            'email.required' => 'Email address is required.',
            'email.email'    => 'Please enter a valid email address.',
            'email.exists'   => 'No account found with this email.',
        ];
    }

    public static function reset(): array
    {
        return [
            'email.required'             => 'Email address is required.',
            'email.exists'               => 'No account found with this email.',
            'otp.required'               => 'OTP is required.',
            'otp.size'                   => 'OTP must be exactly 6 digits.',
            'password.required'          => 'New password is required.',
            'password.min'               => 'Password must be at least 8 characters.',
            'password.confirmed'         => 'Passwords do not match.',
        ];
    }
}