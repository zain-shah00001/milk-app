<?php
// app/Models/SellerProfile.php

namespace App\Models;

use App\Traits\HasKycProfile;
use Illuminate\Database\Eloquent\Model;

class SellerProfile extends Model
{
    use HasKycProfile;

    protected $fillable = [
        'user_id',
        'cnic_front', 'cnic_back', 'cnic_number',
        'profile_photo',
        'phone', 'dob', 'city', 'address', 'country',
        'submitted', 'submitted_at',
        'kyc_status', 'kyc_step',
        'rejection_reason', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'dob'          => 'date',
        'submitted'    => 'boolean',
        'submitted_at' => 'datetime',
        'reviewed_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Steps map
    protected function kycStepsMap(): array
    {
        return [
            0 => 'cnic_upload',      // Step 1 pending
            1 => 'profile_photo',    // Step 2 pending
            2 => 'personal_details', // Step 3 pending
            3 => 'review_submit',    // Step 4 pending
            4 => null,               // Submitted — admin ke paas
        ];
    }

    public function isUnderReview(): bool
    {
        return $this->kyc_status === 'under_review';
    }

    public function isRejected(): bool
    {
        return $this->kyc_status === 'rejected';
    }
}