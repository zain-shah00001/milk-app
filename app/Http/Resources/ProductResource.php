<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\ProductPriceService;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        // Resolve pricing
        $pricing = app(ProductPriceService::class)
            ->calculate($this->resource);

        return [

            // ── Product Basic Info ─────────────
            'id'          => $this->id,

            'name'        => $this->name,

            'slug'        => $this->slug,

            'description' => $this->description,

            // ── Pricing ───────────────────────
            'price' => [

                'original_price' => $pricing['original_price'],

                'discount_percentage' =>
                    $pricing['discount_percentage'],

                'discounted_price' =>
                    $pricing['discounted_price'],

                'final_price' =>
                    $pricing['final_price'],

                'has_active_discount' =>
                    $pricing['has_active_discount'],
            ],

            // ── Product Image ─────────────────
            'image' => $this->image
                ? asset('storage/' . $this->image)
                : null,

            // ── Product Status ───────────────
            'is_active'   => $this->is_active,

            'is_promoted' => $this->is_promoted,

            // ── Inventory ────────────────────
            'inventory' => $this->whenLoaded('inventory', [

                'stock_qty'       => $this->inventory->stock_qty,

                'reserved_qty'    => $this->inventory->reserved_qty,

                'available_qty'   => $this->inventory->available_qty,

                'low_stock_alert' =>
                    $this->inventory->low_stock_alert,

                'is_low_stock' =>
                    $this->inventory->isLowStock(),

                'is_out_of_stock' =>
                    $this->inventory->isOutOfStock(),
            ]),

            // ── Dates ────────────────────────
            'created_at' =>
                $this->created_at?->toDateTimeString(),
        ];
    }
}