<?php
// app/Traits/HasKycProfile.php

namespace App\Traits;

/**
 * Ye trait kisi bhi Profile model mein use karo
 * BuyerProfile, SellerProfile, DeliveryBoyProfile — sab mein same methods
 */
trait HasKycProfile
{
    // ── Status Checkers ─────────────────────
    public function isKycComplete(): bool
    {
        return $this->kyc_status === 'approved';
    }

    public function isKycPending(): bool
    {
        return $this->kyc_status === 'pending';
    }

    public function isStepDone(int $step): bool
    {
        return $this->kyc_step >= $step;
    }

    // ── Next Step ───────────────────────────
    public function nextStep(): ?string
    {
        return $this->kycStepsMap()[$this->kyc_step] ?? null;
    }

    // ── Override in each model ───────────────
    // Har model apna map define karega
    protected function kycStepsMap(): array
    {
        return [];
    }

    // ── Progress Percentage ─────────────────
    public function kycProgress(): int
    {
        $totalSteps = count($this->kycStepsMap());

        if ($totalSteps === 0) return 0;

        return (int) round(($this->kyc_step / $totalSteps) * 100);
    }
}