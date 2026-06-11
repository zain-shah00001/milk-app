<?php
// app/Models/BuyerProfile.php

namespace App\Models;

use App\Traits\HasKycProfile;
use Illuminate\Database\Eloquent\Model;

class BuyerProfile extends Model
{
    use HasKycProfile;

    protected $fillable = [
        'user_id', 'phone', 'dob', 'city',
        'address', 'country', 'profile_photo',
        'kyc_status', 'kyc_step',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Buyer ke steps ka map
    protected function kycStepsMap(): array
    {
        return [
            0 => 'personal_info',   // Step 1 pending
            1 => 'profile_photo',   // Step 2 pending
            2 => null,              // All done
        ];
    }
}