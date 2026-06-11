<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable implements JWTSubject
{
    use Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name','email','password','status',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // JWT required
    public function getJWTIdentifier() { return $this->getKey(); }

public function getJWTCustomClaims(): array
{
    return [
        'role'   => $this->getRoleNames()->first(), // ✅ FIX
        'status' => $this->status,
    ];
}

    // Relationships
    public function buyerProfile()
    {
        return $this->hasOne(BuyerProfile::class);
    }
    public function sellerProfile()
    {
        return $this->hasOne(SellerProfile::class);
    }
    public function supplierProfile()
    {
        return $this->hasOne(SupplierProfile::class);
    }
    public function deliveryBoyProfile()
    {
        return $this->hasOne(DeliveryBoyProfile::class);
    }
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    // Helpers
    public function isKycComplete(): bool
{
    $role = $this->getRoleNames()->first();

    $profile = match($role) {
        'buyer'        => $this->buyerProfile,
        'seller'       => $this->sellerProfile,
        'supplier'     => $this->supplierProfile,
        'delivery_boy' => $this->deliveryBoyProfile,
        default        => null,
    };

    return $profile?->kyc_status === 'complete';
}
    
}