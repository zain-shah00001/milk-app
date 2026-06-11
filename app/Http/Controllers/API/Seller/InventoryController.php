<?php
// app/Http/Controllers/API/Seller/InventoryController.php

namespace App\Http\Controllers\API\Seller;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InventoryController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    // GET — Inventory details
    public function show(int $productId)
    {
        try {

            $inventory = $this->inventoryService->getInventory(
                $productId,
                auth()->id()
            );

            return $this->success([
                'product_id'      => $inventory->product_id,
                'stock_qty'       => $inventory->stock_qty,
                'reserved_qty'    => $inventory->reserved_qty,
                'available_qty'   => $inventory->available_qty,
                'low_stock_alert' => $inventory->low_stock_alert,
                'is_low_stock'    => $inventory->isLowStock(),
                'is_out_of_stock' => $inventory->isOutOfStock(),
            ], 'Inventory fetched.');

        } catch (\Throwable $e) {

            Log::error('[InventoryController] show failed', [
                'product_id' => $productId,
                'error'      => $e->getMessage(),
            ]);

            return $this->error('Something went wrong.', 500);
        }
    }

    // PATCH — Manual stock update
    public function update(Request $request, int $productId)
    {
        $request->validate([
            'stock_qty'       => 'required|integer|min:0',
            'low_stock_alert' => 'nullable|integer|min:1',
        ]);

        try {

            $inventory = $this->inventoryService->manualUpdate(
                $productId,
                auth()->id(),
                $request->stock_qty,
                $request->low_stock_alert ?? 5
            );

            return $this->success([
                'stock_qty'     => $inventory->stock_qty,
                'available_qty' => $inventory->available_qty,
            ], 'Stock updated successfully.');

        } catch (\Throwable $e) {

            Log::error('[InventoryController] update failed', [
                'product_id' => $productId,
                'error'      => $e->getMessage(),
            ]);

            return $this->error('Something went wrong.', 500);
        }
    }
}