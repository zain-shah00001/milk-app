<?php
namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\AuthService;
use App\Traits\ApiResponse;
    use Illuminate\Support\Facades\Log;

class PasswordController extends Controller
{
    use ApiResponse;

    public function __construct(protected AuthService $authService) {}



public function forgot(ForgotPasswordRequest $request)
{
    try {

        $this->authService->sendForgotOtp($request->email);

        return $this->success(
            ['email' => $request->email],
            ' an OTP has been sent.'
        );

    } catch (\Throwable $e) {

        Log::error('Forgot password failed', [
            'email' => $request->email,
            'error' => $e->getMessage(),
        ]);

        return $this->error(
            'Failed to process request.',
            500
        );
    }
}

    public function reset(ResetPasswordRequest $request)
{
    try {

        $result = $this->authService->resetPassword(
            $request->email,
            $request->otp,
            $request->password
        );

        return match(true) {

            $result === 'not_found'
                => $this->error('User not found.', 404),

            $result === 'expired'
                => $this->error('OTP expired.', 410),

            $result === 'invalid'
                => $this->error('Invalid OTP.', 422),

            default
                => $this->success(null, 'Password reset successful. Please login.')
        };

    } catch (\Throwable $e) {

        Log::error('Reset password controller failed', [
            'email' => $request->email,
            'error' => $e->getMessage(),
        ]);

        return $this->error(
            'Something went wrong.',
            500
        );
    }
}
}
