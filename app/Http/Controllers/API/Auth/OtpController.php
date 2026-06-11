<?php
namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OtpVerifyRequest;
use App\Http\Requests\Auth\ResendOtpRequest;
use App\Services\AuthService;
use App\Services\OtpService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;
class OtpController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AuthService $authService,
        protected OtpService  $otpService
    ) {}

    public function verifyEmail(OtpVerifyRequest $request)
{
    try {

        $result = $this->authService->verifyEmailOtp(
            $request->email,
            $request->otp
        );

        return match (true) {

            $result === 'not_found'
                => $this->error('OTP not found. Please request a new one.', 404),

            $result === 'expired'
                => $this->error('OTP has expired. Please request a new one.', 410),

            $result === 'invalid'
                => $this->error('Invalid OTP. Please try again.', 422),

            default
                => $this->success(
                    null, // 🔥 FIX: no data
                    'Email verified successfully.'
                ),
        };

    } catch (\Throwable $e) {

        Log::error('OTP verification failed', [
            'email' => $request->email,
            'error' => $e->getMessage(),
        ]);

        return $this->error(
            'Something went wrong.',
            500
        );
    }
}



public function resend(ResendOtpRequest $request)
{
    try {

        $this->otpService->send(
            $request->email,
            'email_verification'
        );

        return $this->success(
            ['email' => $request->email],
            'OTP resent successfully.'
        );

    } catch (\Throwable $e) {

        Log::error('OTP resend failed', [
            'email' => $request->email,
            'error' => $e->getMessage(),
        ]);

        return $this->error(
            'Failed to resend OTP. Please try again.',
            500
        );
    }
}
}