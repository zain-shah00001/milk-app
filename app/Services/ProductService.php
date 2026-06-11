<?php
// app/Services/ProductService.php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    // ── Properties pehle ────────────────────────
    private string $logPrefix = '[SellerProduct]';
    private string $imagePath = 'products';

    // ── Constructor ─────────────────────────────
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    // ══════════════════════════════════════════
    // GET Seller Products
    // ══════════════════════════════════════════
    public function getSellerProducts(int $sellerId)
    {
        try {

            Log::info("{$this->logPrefix} Fetching seller products", [
                'seller_id' => $sellerId,
            ]);

            return Product::where('seller_id', $sellerId)
                ->with('inventory')
                ->latest()
                ->paginate(10);

        } catch (\Throwable $e) {

            Log::error("{$this->logPrefix} Product fetch failed", [
                'seller_id' => $sellerId,
                'error'     => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    // ══════════════════════════════════════════
    // CREATE PRODUCT
    // ══════════════════════════════════════════
    public function createProduct(
        int $sellerId,
        array $data,
        UploadedFile $image
    ): Product {

        Log::info("{$this->logPrefix} Product creation start", [
            'seller_id' => $sellerId,
            'product'   => $data['name'] ?? null,
        ]);

        return DB::transaction(function () use ($sellerId, $data, $image) {

            // Store image
            $imagePath = $image->store($this->imagePath, 'public');

            // Create product
            $product = Product::create([
                'seller_id'   => $sellerId,
                'name'        => $data['name'],
                'slug'        => $this->generateSlug($data['name']),
                'description' => $data['description'] ?? null,
                'price'       => $data['price'],
                'stock'       => $data['stock'],
                'image'       => $imagePath,
                'is_active'   => true,
                'is_promoted' => false,
            ]);

            // ── Inventory auto create ──────────
            $this->inventoryService->createForProduct(
                $product->id,
                $data['stock'],
                $data['low_stock_alert'] ?? 5
            );

            Log::info("{$this->logPrefix} Product created with inventory", [
                'seller_id'  => $sellerId,
                'product_id' => $product->id,
            ]);

            return $product->load('inventory');
        });
    }

    // ══════════════════════════════════════════
    // UPDATE PRODUCT
    // ══════════════════════════════════════════
    public function updateProduct(
        Product $product,
        array $data,
        ?UploadedFile $image = null
    ): Product {

        Log::info("{$this->logPrefix} Product update start", [
            'product_id' => $product->id,
        ]);

        return DB::transaction(function () use ($product, $data, $image) {

            $this->guardOwnership($product);

            $imagePath = $product->image; // default — purana rakho

            // New image upload
            if ($image) {
                $this->deleteOldImage($product);
                $imagePath = $image->store($this->imagePath, 'public');
            }

            $product->update([
                'name'        => $data['name']        ?? $product->name,
                'price'       => $data['price']       ?? $product->price,
                'stock'       => $data['stock']       ?? $product->stock,
                'description' => $data['description'] ?? $product->description,
                'image'       => $imagePath,
            ]);

            // Inventory sync agar stock change hua
            if (!empty($data['stock'])) {
                $this->inventoryService->manualUpdate(
                    $product->id,
                    $product->seller_id,
                    $data['stock'],
                    $data['low_stock_alert'] ?? 5
                );
            }

            Log::info("{$this->logPrefix} Product updated", [
                'product_id' => $product->id,
            ]);

            return $product->load('inventory')->fresh();
        });
    }

    // ══════════════════════════════════════════
    // DELETE PRODUCT
    // ══════════════════════════════════════════
    public function deleteProduct(Product $product): bool
    {
        Log::info("{$this->logPrefix} Product delete start", [
            'product_id' => $product->id,
        ]);

        return DB::transaction(function () use ($product) {

            $this->guardOwnership($product);

            $this->deleteOldImage($product);

            $product->delete();

            Log::info("{$this->logPrefix} Product deleted", [
                'product_id' => $product->id,
            ]);

            return true;
        });
    }

    // ══════════════════════════════════════════
    // PROMOTE PRODUCT
    // ══════════════════════════════════════════
    public function promoteProduct(Product $product, int $days): Product
    {
        Log::info("{$this->logPrefix} Product promotion start", [
            'product_id' => $product->id,
            'days'       => $days,
        ]);

        return DB::transaction(function () use ($product, $days) {

            $this->guardOwnership($product);

            $product->update([
                'is_promoted'          => true,
                'promotion_expires_at' => now()->addDays($days),
            ]);

            Log::info("{$this->logPrefix} Product promoted", [
                'product_id' => $product->id,
            ]);

            return $product->fresh();
        });
    }

    // ══════════════════════════════════════════
    // PRIVATE METHODS
    // ══════════════════════════════════════════

    private function generateSlug(string $name): string
    {
        return Str::slug($name . '-' . uniqid());
    }

    private function guardOwnership(Product $product): void
    {
        if ($product->seller_id !== auth()->id()) {

            Log::warning("{$this->logPrefix} Unauthorized product access", [
                'product_id' => $product->id,
                'seller_id'  => auth()->id(),
            ]);

            throw new \Exception('unauthorized_product_access');
        }
    }

    private function deleteOldImage(Product $product): void
    {
        if (
            $product->image &&
            Storage::disk('public')->exists($product->image)
        ) {
            Storage::disk('public')->delete($product->image);

            Log::info("{$this->logPrefix} Old image deleted", [
                'product_id' => $product->id,
                'image'      => $product->image,
            ]);
        }
    }
}