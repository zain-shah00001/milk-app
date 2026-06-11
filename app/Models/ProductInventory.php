<?php
// app/Models/ProductInventory.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductInventory extends Model
{
    protected $table = 'product_inventory';

    protected $fillable = [
        'product_id',
        'stock_qty',
        'reserved_qty',
        'low_stock_alert',
    ];

    // ── Relations ───────────────────────────────
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ── Computed: available stock ────────────────
    public function getAvailableQtyAttribute(): int
    {
        return max(0, $this->stock_qty - $this->reserved_qty);
    }

    public function isLowStock(): bool
    {
        return $this->available_qty <= $this->low_stock_alert
            && $this->available_qty > 0;
    }

    public function isOutOfStock(): bool
    {
        return $this->available_qty <= 0;
    }
}