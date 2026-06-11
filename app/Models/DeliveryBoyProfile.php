<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasKycProfile;

class DeliveryBoyProfile extends Model
{
    use HasKycProfile;

   // app/Models/DeliveryBoyProfile.php

protected $fillable = [
    'user_id',
    'cnic_front', 'cnic_back', 'cnic_number',
    'profile_photo',
    'phone', 'dob', 'city', 'address', 'country',
    'vehicle_type', 'vehicle_plate',
    'license_front', 'license_back', 'license_number',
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

// Helpers add karo
public function isUnderReview(): bool
{
    return $this->kyc_status === 'under_review';
}

public function isRejected(): bool
{
    return $this->kyc_status === 'rejected';
}
    // 🔗 Relationships

    // Delivery boy belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Delivery boy works under a seller (user)
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}