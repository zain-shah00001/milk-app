<?php
namespace App\Services;

use App\Models\User;
use App\Models\BuyerProfile;
use App\Models\SellerProfile;
use App\Models\DeliveryBoyProfile;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Jobs\SendOtpJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\UserSession;

use App\Http\Resources\UserResource;
class AuthService


{
    public function __construct(protected OtpService $otpService) {}

   public function register(array $data): User
{
    return DB::transaction(function () use ($data) {

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'status'   => 'active',
        ]);

        $user->assignRole($data['role']);

        match($data['role']) {
            'buyer'  => BuyerProfile::create(['user_id' => $user->id]),
            'seller' => SellerProfile::create(['user_id' => $user->id]),
            'delivery_boy' => DeliveryBoyProfile::create(['user_id' => $user->id]),
        };

        SendOtpJob::dispatch($user->id, 'email_verification')->afterCommit();

        return $user;
    });
}
public function verifyEmailOtp(string $email, string $otp): true|string
{
    return DB::transaction(function () use ($email, $otp) {

        $result = $this->otpService->verify($email, $otp, 'email_verification');

        if ($result !== true) return $result;

        $user = User::where('email', $email)->first();

        if (!$user) return 'not_found';

        $user->update([
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        return true;
    });
}
    public function login(array $data)
{
    $user = User::where('email', $data['email'])->first();

    if (!$user || !Hash::check($data['password'], $user->password)) {
        return 'invalid_credentials';
    }

    if (!$user->email_verified_at) return 'email_not_verified';
    if ($user->status === 'suspended') return 'suspended';

    return $this->generateTokenResponse($user); // ✅ bas ye ek line badlo
}

    public function sendForgotOtp(string $email): void
    {
        // User exist kare ya na kare — same response (security)
        $user = User::where('email', $email)->first();
        if ($user) {
            $this->otpService->send($email, 'forgot_password');
        }
    }

    public function resetPassword(string $email, string $otp, string $password): true|string
{
    try {

        $result = $this->otpService->verify($email, $otp, 'forgot_password');

        if ($result !== true) return $result;

        $user = User::where('email', $email)->first();

        if (!$user) return 'not_found';

        $user->update([
            'password' => Hash::make($password),
        ]);

        Log::info('Password reset successful', [
            'email' => $email,
        ]);

        return true;

    } catch (\Throwable $e) {

        Log::error('Password reset failed', [
            'email' => $email,
            'error' => $e->getMessage(),
        ]);

        throw $e;
    }
}

private function detectDevice(): string
{
    $agent = request()->userAgent();

    if (str_contains($agent, 'Mobile')) {
        return 'Mobile';
    }

    if (str_contains($agent, 'Windows')) {
        return 'Windows PC';
    }

    if (str_contains($agent, 'Mac')) {
        return 'Mac';
    }

    if (str_contains($agent, 'Linux')) {
        return 'Linux';
    }

    return 'Unknown Device';
}
    

public function logout(): bool
{
    try {

        auth()->logout(); // JWT logout (invalidate token)

        return true;

    } catch (\Throwable $e) {

        Log::error('Logout failed', [
            'user_id' => auth()->id(),
            'error'   => $e->getMessage(),
        ]);

        throw $e;
    }
}
   public function refresh(string $refreshToken): array
{
    try {

        JWTAuth::setToken($refreshToken);

        $payload = JWTAuth::getPayload();

        // Verify refresh token
        if ($payload->get('type') !== 'refresh') {

            throw new \Exception('Invalid refresh token');
        }

        $user = auth()->user();

        // Generate new access token
        $newAccessToken = JWTAuth::fromUser($user);

        // Generate new refresh token
        $newRefreshToken = JWTAuth::claims([
            'type' => 'refresh'
        ])->fromUser($user);

        return [

            'access_token' => $newAccessToken,

            'refresh_token' => $newRefreshToken,

            'token_type' => 'Bearer',

            'expires_in' => config('jwt.ttl') * 60,
        ];

    } catch (\Throwable $e) {

        throw $e;
    }
}

    // Private helper — token response banana
    private function generateTokenResponse(User $user): array
{
    // ══════════════════════════════
    // Generate Access Token
    // ══════════════════════════════
    $accessToken = JWTAuth::fromUser($user);

    // ══════════════════════════════
    // Generate Refresh Token
    // ══════════════════════════════
    $refreshToken = JWTAuth::claims([
        'type' => 'refresh',
    ])->fromUser($user);

    // ══════════════════════════════
    // Store User Session
    // ══════════════════════════════
    UserSession::create([

        'user_id' => $user->id,

        // Store access token
        'token' => $accessToken,

        'ip_address' => request()->ip(),

        'user_agent' => request()->userAgent(),

        'device' => $this->detectDevice(),

        'last_activity' => now(),

        'expires_at' => now()->addMinutes(
            config('jwt.ttl')
        ),

        'is_active' => true,
    ]);

    // ══════════════════════════════
    // Return Response
    // ══════════════════════════════
    return [

        'user' => $user,

        'access_token' => $accessToken,

        'refresh_token' => $refreshToken,

        'token_type' => 'Bearer',

        'expires_in' => config('jwt.ttl') * 60,

        'roles' => $user->getRoleNames(),
    ];
}
}