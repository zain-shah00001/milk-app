<?php
namespace App\Services;

use App\Models\EmailOtp;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class OtpService
{

public function send(string $email, string $type): void
{
    try {

        DB::transaction(function () use ($email, $type) {

            // 🧹 Delete old OTPs
            EmailOtp::where('email', $email)
                ->where('type', $type)
                ->delete();

            // 🔐 Generate OTP (helper use karo agar banaya hai)
            $otp = generate_otp(); // or keep your logic

            // 💾 Store OTP
            EmailOtp::create([
                'email'      => $email,
                'otp'        => Hash::make($otp),
                'type'       => $type,
                'expires_at' => now()->addMinutes(10),
                'is_used'    => false,
            ]);

            // ⚡ FAST MAIL (no blade, but still optimized)
            Mail::raw(
    "Your Milk App OTP is: {$otp}\n\nThis OTP expires in 10 minutes.",
    function ($message) use ($email) {
        $message->to($email)
                ->subject('Your OTP');
    }
);

Log::info('OTP Generated', [
    'email' => $email,
    'otp' => $otp
]);

            // 📝 Log success
            Log::info('OTP sent successfully', [
                'email' => mask_email($email),
                'type'  => $type,
            ]);
        });

    } catch (\Throwable $e) {

        // ❌ Log error
        Log::error('OTP sending failed', [
            'email' => mask_email($email),
            'type'  => $type,
            'error' => $e->getMessage(),
        ]);

        throw $e; // important (controller handle karega)
    }
}

public function verify(
    string $email,
    string $otp,
    string $type
): true|string {

    try {

        $record = EmailOtp::where('email', $email)
            ->where('type', $type)
            ->where('is_used', false)
            ->latest()
            ->first();

        if (!$record) {
            return 'not_found';
        }

        if ($record->expires_at < now()) {

            $record->delete();

            return 'expired';
        }

        if (!Hash::check($otp, $record->otp)) {
            return 'invalid';
        }

        // OTP consumed → remove permanently
        $record->delete();

        Log::info('OTP verified successfully', [
            'email' => $email,
            'type'  => $type,
        ]);

        return true;

    } catch (\Throwable $e) {

        Log::error('OTP verification failed', [
            'email' => $email,
            'type'  => $type,
            'error' => $e->getMessage(),
        ]);

        throw $e;
    }
}
}