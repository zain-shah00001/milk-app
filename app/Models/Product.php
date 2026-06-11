<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
        
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function inventory()
{
    return $this->hasOne(ProductInventory::class);
}

// Available hai?
public function isAvailable(): bool
{
    return $this->is_active &&
           $this->inventory &&
           $this->inventory->available_qty > 0;
}
public function promotions()
{
    return $this->morphToMany(Promotion::class, 'targetable', 'promotion_targets');
}


public function getPromotionActiveAttribute(): bool
{
    return $this->is_promoted
        && $this->promotion_expires_at
        && $this->promotion_expires_at->isFuture();
}

public function scopePromoted($query)
{
    return $query
        ->where('is_promoted', true)
        ->where('promotion_expires_at', '>', now());
}
}
