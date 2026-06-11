<?php

namespace App\Http\Messages\Auth;

class AuthMessages
{
    public const LOGIN_SUCCESS = 'Login successful.';
    public const INVALID_CREDENTIALS = 'Invalid email or password.';
    public const EMAIL_NOT_VERIFIED = 'Please verify your email first.';
    public const SUSPENDED = 'Your account has been suspended. Contact support.';
    public const LOGIN_FAILED = 'Something went wrong during login.';

    public const REGISTER_SUCCESS = 'Registration successful. Please check your email for OTP.';
    public const LOGOUT_SUCCESS = 'Logged out successfully.';
    public const LOGOUT_FAILED  = 'Logout failed. Please try again.';
}