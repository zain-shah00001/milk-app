<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promotion extends Model
{
    protected $fillable = [
        'name', 'type', 'value',
        'starts_at', 'expires_at', 'is_active'
    ];

    public function targets()
    {
        return $this->hasMany(PromotionTarget::class);
    }

    public function products()
    {
        return $this->morphedByMany(Product::class, 'targetable', 'promotion_targets');
    }
}