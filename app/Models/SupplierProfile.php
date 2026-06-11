<?php
// app/Models/SupplierProfile.php

namespace App\Models;

use App\Traits\HasKycProfile;
use Illuminate\Database\Eloquent\Model;

class SupplierProfile extends Model
{
    use HasKycProfile;

    protected $fillable = [
        'user_id',
        'seller_id',
        'cnic_front', 'cnic_back', 'cnic_number',
        'profile_photo',
        'business_name', 'phone', 'city', 'address', 'country',
        'kyc_status', 'kyc_step',
    ];

    protected $casts = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    protected function kycStepsMap(): array
    {
        return [
            0 => 'cnic_upload',
            1 => 'profile_photo',
            2 => 'business_details',
            3 => null, // approved
        ];
    }
}