<?php
namespace App\Console\Commands;

use Throwable;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ProductPromotion;

class ExpireProductPromotions extends Command
{
    protected $signature = 'products:expire-promotions';

    protected $description = 'Expire old product promotions';

    public function handle()
    {
        try {

            Log::info('[PromotionExpiry] Started');

            DB::transaction(function () {

                $expiredProducts = Product::where('is_promoted', true)

                    ->whereNotNull('promotion_expires_at')

                    ->where('promotion_expires_at', '<=', now())

                    ->get();

                foreach ($expiredProducts as $product) {

                    // update product
                    $product->update([

                        'is_promoted' => false,

                        'promotion_expires_at' => null,
                    ]);

                    // update promotion history
                    ProductPromotion::where('product_id', $product->id)

                        ->where('status', 'active')

                        ->update([
                            'status' => 'expired',
                        ]);

                    Log::info('[PromotionExpiry] Product expired', [

                        'product_id' => $product->id,
                    ]);
                }
            });

            Log::info('[PromotionExpiry] Completed');

        } catch (Throwable $e) {

            Log::error('[PromotionExpiry] Failed', [

                'error' => $e->getMessage(),
            ]);
        }
    }
}