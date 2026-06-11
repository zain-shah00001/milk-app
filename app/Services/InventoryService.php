<?php
// app/Services/InventoryService.php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductInventory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    private string $logPrefix = '[Inventory]';

    // ══════════════════════════════════════════
    // CREATE — Product banne ke saath
    // ══════════════════════════════════════════
    public function createForProduct(int $productId, int $stockQty, int $alertQty = 5): ProductInventory
    {
        Log::info("{$this->logPrefix} Creating inventory", [
            'product_id' => $productId,
            'stock_qty'  => $stockQty,
        ]);

        return ProductInventory::create([
            'product_id'      => $productId,
            'stock_qty'       => $stockQty,
            'reserved_qty'    => 0,
            'low_stock_alert' => $alertQty,
        ]);
    }

    // ══════════════════════════════════════════
    // RESERVE — Order place hone pe
    // ══════════════════════════════════════════
    public function reserve(int $productId, int $qty): void
    {
        Log::info("{$this->logPrefix} Reserving stock", [
            'product_id' => $productId,
            'qty'        => $qty,
        ]);

        DB::transaction(function () use ($productId, $qty) {

            $inventory = ProductInventory::where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($inventory->available_qty < $qty) {
                throw new \Exception('insufficient_stock');
            }

            $inventory->increment('reserved_qty', $qty);

            Log::info("{$this->logPrefix} Stock reserved", [
                'product_id'   => $productId,
                'qty'          => $qty,
                'available_now'=> $inventory->fresh()->available_qty,
            ]);

            $this->syncProductStatus($productId);
        });
    }

    // ══════════════════════════════════════════
    // RELEASE — Order reject/cancel pe
    // ══════════════════════════════════════════
    public function release(int $productId, int $qty): void
    {
        Log::info("{$this->logPrefix} Releasing reserved stock", [
            'product_id' => $productId,
            'qty'        => $qty,
        ]);

        DB::transaction(function () use ($productId, $qty) {

            $inventory = ProductInventory::where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->decrement('reserved_qty', $qty);

            Log::info("{$this->logPrefix} Stock released", [
                'product_id' => $productId,
                'qty'        => $qty,
            ]);

            $this->syncProductStatus($productId);
        });
    }

    // ══════════════════════════════════════════
    // DEDUCT — Order deliver hone pe
    // ══════════════════════════════════════════
    public function deduct(int $productId, int $qty): void
    {
        Log::info("{$this->logPrefix} Deducting stock", [
            'product_id' => $productId,
            'qty'        => $qty,
        ]);

        DB::transaction(function () use ($productId, $qty) {

            $inventory = ProductInventory::where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->decrement('stock_qty', $qty);
            $inventory->decrement('reserved_qty', $qty);

            Log::info("{$this->logPrefix} Stock deducted permanently", [
                'product_id'    => $productId,
                'qty'           => $qty,
                'stock_now'     => $inventory->fresh()->stock_qty,
            ]);

            $this->syncProductStatus($productId);
        });
    }

    // ══════════════════════════════════════════
    // RESTOCK — Order return pe
    // ══════════════════════════════════════════
    public function restock(int $productId, int $qty): void
    {
        Log::info("{$this->logPrefix} Restocking", [
            'product_id' => $productId,
            'qty'        => $qty,
        ]);

        DB::transaction(function () use ($productId, $qty) {

            $inventory = ProductInventory::where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->increment('stock_qty', $qty);

            Log::info("{$this->logPrefix} Restocked", [
                'product_id' => $productId,
                'qty'        => $qty,
            ]);

            $this->syncProductStatus($productId);
        });
    }

    // ══════════════════════════════════════════
    // MANUAL UPDATE — Seller restock kare
    // ══════════════════════════════════════════
    public function manualUpdate(int $productId, int $sellerId, int $stockQty, int $alertQty = 5): ProductInventory
    {
        Log::info("{$this->logPrefix} Manual stock update", [
            'product_id' => $productId,
            'seller_id'  => $sellerId,
            'new_qty'    => $stockQty,
        ]);

        return DB::transaction(function () use ($productId, $sellerId, $stockQty, $alertQty) {

            // Ownership check
            $product = Product::where('id', $productId)
                ->where('seller_id', $sellerId)
                ->firstOrFail();

            $inventory = ProductInventory::where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->update([
                'stock_qty'       => $stockQty,
                'low_stock_alert' => $alertQty,
            ]);

            Log::info("{$this->logPrefix} Manual update done", [
                'product_id'  => $productId,
                'new_stock'   => $stockQty,
                'available'   => $inventory->fresh()->available_qty,
            ]);

            $this->syncProductStatus($productId);

            return $inventory->fresh();
        });
    }

    // ══════════════════════════════════════════
    // GET — Inventory details
    // ══════════════════════════════════════════
    public function getInventory(int $productId, int $sellerId): ProductInventory
    {
        // Ownership check
        Product::where('id', $productId)
            ->where('seller_id', $sellerId)
            ->firstOrFail();

        return ProductInventory::where('product_id', $productId)->firstOrFail();
    }

    // ══════════════════════════════════════════
    // PRIVATE — Product status sync
    // ══════════════════════════════════════════
    private function syncProductStatus(int $productId): void
    {
        $inventory = ProductInventory::where('product_id', $productId)->first();
        $product   = Product::find($productId);

        if (!$inventory || !$product) return;

        if ($inventory->isOutOfStock()) {

            $product->update(['is_active' => false]);

            Log::warning("{$this->logPrefix} Product marked out of stock", [
                'product_id' => $productId,
            ]);

        } elseif (!$product->is_active) {

            $product->update(['is_active' => true]);

            Log::info("{$this->logPrefix} Product marked active again", [
                'product_id' => $productId,
            ]);
        }
    }
}