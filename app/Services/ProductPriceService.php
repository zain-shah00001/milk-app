<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Log;

class ProductPriceService
{
    /**
     * Calculate final product price with active promotion
     */
    public function calculate(Product $product): array
    {
        try {

            $this->log('Calculating product price', $product);

            // Get active promotion (clean method separation)
            $promotion = $this->getActivePromotion($product);

            $originalPrice = (float) $product->price;

            // NO PROMOTION CASE
            if (!$promotion) {

                $this->log('No active promotion found', $product);

                return $this->buildResponse(
                    $originalPrice,
                    0,
                    $originalPrice,
                    false
                );
            }

            // CALCULATE DISCOUNT
            $discount = $this->calculateDiscount(
                $originalPrice,
                $promotion->type,
                (float) $promotion->value
            );

            $finalPrice = max(0, $originalPrice - $discount);

            $this->log('Promotion applied successfully', $product, [
                'promotion_id' => $promotion->id,
                'discount' => $discount,
                'final_price' => $finalPrice
            ]);

            return $this->buildResponse(
                $originalPrice,
                $discount,
                $finalPrice,
                true,
                $promotion
            );

        } catch (\Throwable $e) {

            Log::error('[ProductPriceService] Price calculation failed', [
                'product_id' => $product->id ?? null,
                'error' => $e->getMessage()
            ]);

            return $this->buildResponse(
                $product->price ?? 0,
                0,
                $product->price ?? 0,
                false,
                null,
                'pricing_failed'
            );
        }
    }

    /**
     * Get active promotion for product
     */
    private function getActivePromotion(Product $product)
    {
        return $product->promotions()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>', now())
            ->latest()
            ->first();
    }

    /**
     * Calculate discount based on type
     */
    private function calculateDiscount(float $price, string $type, float $value): float
    {
        return match ($type) {

            'percentage' => ($price * $value) / 100,

            'fixed'      => $value,

            'bogo'       => $price, // placeholder logic

            default      => 0,
        };
    }

    /**
     * Standard response builder
     */
    private function buildResponse(
        float $original,
        float $discount,
        float $final,
        bool $active,
        $promotion = null,
        ?string $error = null
    ): array {
        return [
            'original_price'    => $original,
            'discount'          => $discount,
            'final_price'       => $final,
            'promotion_active'  => $active,

            'promotion' => $promotion ? [
                'id'    => $promotion->id,
                'type'  => $promotion->type,
                'value' => $promotion->value,
            ] : null,

            'error' => $error,
        ];
    }

    /**
     * Central logging helper
     */
    private function log(string $message, Product $product, array $extra = []): void
    {
        Log::info('[ProductPriceService] ' . $message, array_merge([
            'product_id' => $product->id,
            'price' => $product->price,
        ], $extra));
    }
}