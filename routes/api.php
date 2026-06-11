<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Auth\OtpController;
use App\Http\Controllers\API\Auth\PasswordController;
use App\Http\Controllers\API\Profile\BuyerProfileController;
use App\Http\Controllers\API\Profile\SellerProfileController;
use App\Http\Controllers\API\Profile\DeliveryBoyProfileController;
use App\Http\Controllers\API\Admin\SellerKycAdminController;
use App\Http\Controllers\API\Seller\DeliveryReviewController;
use App\Http\Controllers\API\Seller\ProductController;
use App\Http\Controllers\API\Seller\SupplierController;
use App\Http\Controllers\API\Seller\InventoryController;
use App\Http\Controllers\API\Seller\PromotionController;

Route::prefix('v1')->group(function () {

    // ══════════════════════════════════════════
    // PUBLIC
    // ══════════════════════════════════════════
    Route::prefix('auth')->group(function () {
        Route::post('register',        [AuthController::class,    'register']);
        Route::post('login',           [AuthController::class,    'login']);
        Route::post('verify-otp',      [OtpController::class,     'verifyEmail']);
        Route::post('resend-otp',      [OtpController::class,     'resend']);
        Route::post('forgot-password', [PasswordController::class,'forgot']);
        Route::post('reset-password',  [PasswordController::class,'reset']);
    });

    // ══════════════════════════════════════════
    // PROTECTED
    // ══════════════════════════════════════════
    Route::middleware('auth:api')->group(function () {

        // ── Auth ───────────────────────────────
        Route::prefix('auth')->group(function () {
            Route::post('logout',  [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::get('me',       [AuthController::class, 'me']);
        });

        // ── Buyer KYC ──────────────────────────
        Route::prefix('buyer/profile')
             ->middleware('role:buyer')
             ->group(function () {
                 Route::get('/',              [BuyerProfileController::class, 'show']);
                 Route::post('personal-info', [BuyerProfileController::class, 'personalInfo']);
                 Route::post('photo',         [BuyerProfileController::class, 'uploadPhoto']);
             });

        // ── Seller KYC ─────────────────────────
        Route::prefix('seller/profile')
             ->middleware('role:seller')
             ->group(function () {
                 Route::get('/',        [SellerProfileController::class, 'show']);
                 Route::post('cnic',    [SellerProfileController::class, 'uploadCnic']);
                 Route::post('photo',   [SellerProfileController::class, 'uploadPhoto']);
                 Route::post('details', [SellerProfileController::class, 'saveDetails']);
                 Route::post('submit',  [SellerProfileController::class, 'submitForReview']);
             });

        // ── Seller — Delivery Review ────────────
        Route::prefix('seller/delivery-kyc')
             ->middleware('role:seller')
             ->group(function () {
                 Route::get('pending',       [DeliveryReviewController::class, 'pendingList']);
                 Route::post('{id}/approve', [DeliveryReviewController::class, 'approve']);
                 Route::post('{id}/reject',  [DeliveryReviewController::class, 'reject']);
             });

        // ── Delivery Boy KYC ───────────────────
        Route::prefix('delivery/profile')
             ->middleware('role:delivery_boy')
             ->group(function () {
                 Route::get('/',        [DeliveryBoyProfileController::class, 'show']);
                 Route::post('cnic',    [DeliveryBoyProfileController::class, 'uploadCnic']);
                 Route::post('photo',   [DeliveryBoyProfileController::class, 'uploadPhoto']);
                 Route::post('details', [DeliveryBoyProfileController::class, 'saveDetails']);
                 Route::post('license', [DeliveryBoyProfileController::class, 'uploadLicense']);
             });

        // ── Superadmin — Seller Review ──────────
        Route::prefix('admin/seller-kyc')
             ->middleware('role:superadmin')
             ->group(function () {
                 Route::get('pending',       [SellerKycAdminController::class, 'pendingList']);
                 Route::post('{id}/approve', [SellerKycAdminController::class, 'approve']);
                 Route::post('{id}/reject',  [SellerKycAdminController::class, 'reject']);
             });

        // ── Seller — Products + Inventory ───────
        Route::prefix('seller/products')
             ->middleware('role:seller')
             ->group(function () {
                 Route::get('/',              [ProductController::class,   'index']);
                 Route::post('/',             [ProductController::class,   'store']);
                 Route::put('{id}',           [ProductController::class,   'update']);
                 Route::delete('{id}',        [ProductController::class,   'destroy']);
                 Route::get('{id}/inventory', [InventoryController::class, 'show']);
                 Route::patch('{id}/inventory',[InventoryController::class,'update']);
             });

    Route::prefix('/seller/promotions')
    ->middleware('auth:api')
    ->group(function () {

        // CREATE PROMOTION
        Route::post('/', [PromotionController::class, 'store']);

        // UPDATE PROMOTION
        Route::put('{id}', [PromotionController::class, 'update']);

        // DELETE PROMOTION
        Route::delete('{id}', [PromotionController::class, 'destroy']);

        // GET ALL PROMOTIONS
        Route::get('/', [PromotionController::class, 'index']);

        // ATTACH TO PRODUCT
        Route::post('{promotion}/attach/product/{product}', 
            [PromotionController::class, 'attachProduct']);

        // DETACH FROM PRODUCT
        Route::delete('{promotion}/detach/product/{product}', 
            [PromotionController::class, 'detachProduct']);
    });
        // ── Seller — Suppliers ──────────────────
        Route::prefix('seller/suppliers')
             ->middleware('role:seller')
             ->group(function () {
                 Route::get('/',            [SupplierController::class, 'index']);
                 Route::post('create',      [SupplierController::class, 'create']);
                 Route::post('{id}/cnic',   [SupplierController::class, 'uploadCnic']);
                 Route::post('{id}/photo',  [SupplierController::class, 'uploadPhoto']);
                 Route::post('{id}/details',[SupplierController::class, 'saveDetails']);
             });

    });
});