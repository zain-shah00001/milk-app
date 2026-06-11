<?php
namespace App\Http\Messages\Auth;

class RegisterMessages
{
    public static function messages(): array
    {
        return [
            'name.required'              => 'Name is required.',
            'name.max'                   => 'Name cannot exceed 100 characters.',
            'email.required'             => 'Email address is required.',
            'email.email'                => 'Please enter a valid email address.',
            'email.unique'               => 'This email is already registered.',
            'password.required'          => 'Password is required.',
            'password.min'               => 'Password must be at least 8 characters.',
            'password.confirmed'         => 'Passwords do not match.',
            'password_confirmation.required' => 'Please confirm your password.',
            
        ];
    }
}