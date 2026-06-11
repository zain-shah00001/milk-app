<?php

namespace App\Jobs;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendOtpJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
    public int $userId,
    public string $type
) {}

   public function handle(OtpService $otpService): void
{
    $user = User::find($this->userId);

    if (!$user) {
        Log::error('User not found for OTP job', [
            'user_id' => $this->userId
        ]);
        return;
    }

    $otpService->send($user->email, $this->type);
}
}