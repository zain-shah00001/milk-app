<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PromotionTarget extends Model
{
    use HasFactory;

    protected $fillable = [

        'promotion_id',

        'targetable_type',

        'targetable_id',
    ];

    /**
     * Promotion Relation
     */
    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    /**
     * Polymorphic Relation
     */
    public function targetable()
    {
        return $this->morphTo();
    }
}