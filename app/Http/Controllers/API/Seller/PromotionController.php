<?php

namespace App\Http\Controllers\API\Seller;

use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use App\Models\Product;
use App\Models\Promotion;

use App\Traits\ApiResponse;
use App\Http\Controllers\Controller;

use App\Services\PromotionService;
use App\Http\Messages\Profile\ProfileMessages;

class PromotionController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected PromotionService $promotionService
    ) {}

    /**
     * =========================================
     * CREATE PROMOTION
     * =========================================
     */
    public function store(Request $request)
    {
        try {

            $request->validate([
                'name'       => 'required|string|max:255',
                'type'       => 'required|in:percentage,fixed,bogo',
                'value'      => 'nullable|numeric',
                'starts_at'  => 'required|date',
                'expires_at' => 'required|date|after:starts_at',
            ]);

            $promotion = Promotion::create([
                'name'       => $request->name,
                'type'       => $request->type,
                'value'      => $request->value,
                'starts_at'  => $request->starts_at,
                'expires_at' => $request->expires_at,
                'is_active'  => true,
            ]);

            Log::info('[Promotion] Created', [
                'promotion_id' => $promotion->id,
                'seller_id' => auth()->id(),
            ]);

            return $this->success(
                $promotion,
                ProfileMessages::PROMOTION_CREATED
            );

        } catch (Throwable $e) {

            Log::error('[Promotion] Store failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(
                ProfileMessages::PROMOTION_CREATE_FAILED,
                500
            );
        }
    }

    /**
     * =========================================
     * GET ALL PROMOTIONS
     * =========================================
     */
    public function index()
    {
        try {

            $promotions = Promotion::latest()->get();

            return $this->success(
                $promotions,
                ProfileMessages::PROMOTION_LIST_FETCHED
            );

        } catch (Throwable $e) {

            Log::error('[Promotion] Index failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(
                ProfileMessages::SOMETHING_WENT_WRONG,
                500
            );
        }
    }

    /**
     * =========================================
     * UPDATE PROMOTION
     * =========================================
     */
    public function update(Request $request, $id)
    {
        try {

            $promotion = Promotion::find($id);

            if (!$promotion) {
                return $this->error(
                    ProfileMessages::NOT_FOUND,
                    404
                );
            }

            $promotion->update($request->only([
                'name',
                'type',
                'value',
                'starts_at',
                'expires_at',
                'is_active'
            ]));

            Log::info('[Promotion] Updated', [
                'promotion_id' => $promotion->id,
            ]);

            return $this->success(
                $promotion,
                ProfileMessages::PROMOTION_UPDATED
            );

        } catch (Throwable $e) {

            Log::error('[Promotion] Update failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(
                ProfileMessages::PROMOTION_UPDATE_FAILED,
                500
            );
        }
    }

    /**
     * =========================================
     * DELETE PROMOTION
     * =========================================
     */
    public function destroy($id)
    {
        try {

            $promotion = Promotion::find($id);

            if (!$promotion) {
                return $this->error(
                    ProfileMessages::NOT_FOUND,
                    404
                );
            }

            $promotion->delete();

            return $this->success(
                null,
                ProfileMessages::PROMOTION_DELETED
            );

        } catch (Throwable $e) {

            Log::error('[Promotion] Delete failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(
                ProfileMessages::PROMOTION_DELETE_FAILED,
                500
            );
        }
    }

    /**
     * =========================================
     * ATTACH PROMOTION TO PRODUCT
     * =========================================
     */
    public function attachProduct($promotionId, $productId)
    {
        try {

            $promotion = Promotion::find($promotionId);
            $product   = Product::find($productId);

            if (!$promotion || !$product) {
                return $this->error(
                    ProfileMessages::NOT_FOUND,
                    404
                );
            }

            $exists = $promotion->targets()
                ->where('targetable_type', Product::class)
                ->where('targetable_id', $product->id)
                ->exists();

            if (!$exists) {
                $promotion->targets()->create([
                    'targetable_type' => Product::class,
                    'targetable_id'   => $product->id,
                ]);
            }

            $product->update(['is_promoted' => true]);

            return $this->success(
                null,
                ProfileMessages::PROMOTION_ATTACHED
            );

        } catch (Throwable $e) {

            Log::error('[Promotion] Attach failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->error(
                ProfileMessages::PROMOTION_ATTACH_FAILED,
                500
            );
        }
    }

    /**
     * =========================================
     * DETACH PROMOTION FROM PRODUCT
     * =========================================
     */
    public function detachProduct($promotionId, $productId)
{
    try {

        $promotion = Promotion::find($promotionId);
        $product = Product::find($productId);

        if (!$promotion || !$product) {
            return $this->error(
                ProfileMessages::NOT_FOUND,
                404
            );
        }

        // STEP 1: check if relation exists
        $relation = $promotion->targets()
            ->where('targetable_type', Product::class)
            ->where('targetable_id', $product->id)
            ->first();

        // STEP 2: if not found → already detached
        if (!$relation) {
            return $this->error(
                'Product is not attached to this promotion.',
                400
            );
        }

        // STEP 3: delete relation
        $relation->delete();

        // STEP 4: re-check active promotions
        $stillActive = Promotion::whereHas('targets', function ($q) use ($product) {
                $q->where('targetable_type', Product::class)
                  ->where('targetable_id', $product->id);
            })
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->exists();

        if (!$stillActive) {
            $product->update(['is_promoted' => false]);
        }

        return $this->success(
            null,
            ProfileMessages::PROMOTION_DETACHED
        );

    } catch (Throwable $e) {

        Log::error('[Promotion] Detach failed', [
            'error' => $e->getMessage(),
        ]);

        return $this->error(
            ProfileMessages::PROMOTION_DETACH_FAILED,
            500
        );
    }
}
}