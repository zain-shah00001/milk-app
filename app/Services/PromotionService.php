<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class PromotionService
{
    /**
     * Create promotion for product
     */
    public function createPromotion(
    int $sellerId,
    array $data
)
{
    try {

        Log::info('[PromotionService] Creating independent promotion', [
            'seller_id' => $sellerId,
            'type' => $data['type']
        ]);

        $promotion = Promotion::create([

            'name' => $data['name'],

            'type' => $data['type'],

            'value' => $data['value'] ?? 0,

            'starts_at' => $data['starts_at'],

            'expires_at' => $data['expires_at'],

            'is_active' => true,
        ]);

        Log::info('[PromotionService] Promotion created', [

            'promotion_id' => $promotion->id
        ]);

        return $promotion;

    } catch (\Throwable $e) {

        Log::error('[PromotionService] Creation failed', [

            'error' => $e->getMessage()
        ]);

        throw $e;
    }
}
}