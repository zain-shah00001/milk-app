<?php
// app/Http/Messages/Profile/ProfileMessages.php

namespace App\Http\Messages\Profile;

class ProfileMessages
{
    // ══════════════════════════════════════════
    // GENERIC — Har role ke liye common
    // ══════════════════════════════════════════
    const PROFILE_FETCHED       = 'Profile fetched successfully.';
    const PROFILE_UPDATED       = 'Profile updated successfully.';
    const STEP_PENDING          = 'Please complete the previous step first.';
    const KYC_ALREADY_APPROVED  = 'Your KYC is already approved.';
    const KYC_UNDER_REVIEW      = 'Your KYC is currently under review.';
    const PHOTO_DELETED         = 'Profile photo removed successfully.';
    const SOMETHING_WENT_WRONG  = 'Something went wrong. Please try again.';
    const UNAUTHORIZED          = 'You are not authorized to perform this action.';
    const NOT_FOUND             = 'Profile not found.';

    // ══════════════════════════════════════════
    // BUYER
    // ══════════════════════════════════════════
    const BUYER_PERSONAL_INFO_SAVED = 'Personal information saved successfully.';
    const BUYER_PHOTO_UPLOADED      = 'Profile photo uploaded successfully.';
    const BUYER_KYC_COMPLETED       = 'KYC completed! Your buyer account is now active.';
    const BUYER_KYC_FAILED          = 'Buyer KYC verification failed.';

    // ══════════════════════════════════════════
    // SELLER
    // ══════════════════════════════════════════
    const SELLER_PERSONAL_INFO_SAVED  = 'Seller personal information saved.';
    const SELLER_BUSINESS_INFO_SAVED  = 'Business information saved successfully.';
    const SELLER_DOCUMENTS_UPLOADED   = 'Business documents uploaded successfully.';
    const SELLER_KYC_COMPLETED        = 'KYC completed! Your seller account is now active.';
    const SELLER_KYC_FAILED           = 'Seller KYC verification failed.';
   const SELLER_CNIC_UPLOADED        = 'CNIC documents uploaded successfully.';
   const SELLER_PHOTO_UPLOADED       = 'Profile photo uploaded successfully.';
   const SELLER_DETAILS_SAVED        = 'Personal details saved successfully.';
const SELLER_KYC_SUBMITTED        = 'KYC submitted! Awaiting superadmin review.';
const SELLER_UNDER_REVIEW      = 'Your KYC is currently under review.';

const SELLER_KYC_APPROVED         = 'Congratulations! Your seller account is now active.';
const SELLER_KYC_REJECTED         = 'Your KYC was rejected. Please check the reason and resubmit.';
const SELLER_ALREADY_SUBMITTED    = 'KYC already submitted and is under review.';

    // ══════════════════════════════════════════
    // DELIVERY BOY
    // ══════════════════════════════════════════
    const DELIVERY_PERSONAL_INFO_SAVED  = 'Personal information saved successfully.';
    const DELIVERY_VEHICLE_INFO_SAVED   = 'Vehicle information saved successfully.';
    const DELIVERY_DOCUMENTS_UPLOADED   = 'Driving license & documents uploaded.';
    const DELIVERY_KYC_COMPLETED        = 'KYC completed! You can now accept deliveries.';
    const DELIVERY_KYC_FAILED           = 'Delivery boy KYC verification failed.';

    // ══════════════════════════════════════════
    // SHOPKEEPER
    // ══════════════════════════════════════════
    const SHOPKEEPER_PERSONAL_INFO_SAVED  = 'Personal information saved successfully.';
    const SHOPKEEPER_SHOP_INFO_SAVED      = 'Shop information saved successfully.';
    const SHOPKEEPER_DOCUMENTS_UPLOADED   = 'Shop documents uploaded successfully.';
    const SHOPKEEPER_KYC_COMPLETED        = 'KYC completed! Your shop is now active.';
    const SHOPKEEPER_KYC_FAILED           = 'Shopkeeper KYC verification failed.';



    

// ══════════════════════════════════════════
// DELIVERY BOY
// ══════════════════════════════════════════
const DELIVERY_CNIC_UPLOADED    = 'CNIC documents uploaded successfully.';
const DELIVERY_PHOTO_UPLOADED   = 'Profile photo uploaded successfully.';
const DELIVERY_DETAILS_SAVED    = 'Personal and vehicle details saved successfully.';
const DELIVERY_KYC_SUBMITTED    = 'KYC submitted! Awaiting seller review.';
const DELIVERY_UNDER_REVIEW     = 'Your KYC is currently under review.';
const DELIVERY_KYC_APPROVED     = 'Congratulations! You can now accept deliveries.';
const DELIVERY_KYC_REJECTED     = 'KYC rejected. Please check reason and resubmit.';



// app/Http/Messages/Profile/ProfileMessages.php mein add karo:

// ══════════════════════════════════════════
// SUPPLIER
// ══════════════════════════════════════════
const SUPPLIER_CREATED          = 'Supplier account created successfully.';
const SUPPLIER_CNIC_UPLOADED    = 'Supplier CNIC uploaded successfully.';
const SUPPLIER_PHOTO_UPLOADED   = 'Supplier photo uploaded successfully.';
const SUPPLIER_DETAILS_SAVED    = 'Supplier business details saved successfully.';
const SUPPLIER_KYC_COMPLETED    = 'Supplier KYC completed and approved.';
const SUPPLIER_NOT_YOURS        = 'This supplier does not belong to you.';
const SUPPLIER_LIST_FETCHED     = 'Suppliers fetched successfully.';



// ══════════════════════════════════════════
// PROMOTIONS
// ══════════════════════════════════════════

const PROMOTION_CREATED            = 'Promotion created successfully.';
const PROMOTION_UPDATED            = 'Promotion updated successfully.';
const PROMOTION_DELETED            = 'Promotion deleted successfully.';
const PROMOTION_FETCHED            = 'Promotion fetched successfully.';
const PROMOTION_LIST_FETCHED       = 'Promotions fetched successfully.';
const PROMOTION_ATTACHED           = 'Promotion attached successfully.';
const PROMOTION_DETACHED           = 'Promotion detached successfully.';

const PROMOTION_ALREADY_EXISTS     = 'Product already has an active promotion.';
const PROMOTION_NOT_FOUND          = 'Promotion not found.';
const PROMOTION_ATTACH_FAILED      = 'Failed to attach promotion.';
const PROMOTION_DETACH_FAILED      = 'Failed to detach promotion.';
const PROMOTION_CREATE_FAILED      = 'Promotion creation failed.';
const PROMOTION_UPDATE_FAILED      = 'Promotion update failed.';
const PROMOTION_DELETE_FAILED      = 'Promotion delete failed.';
// ══════════════════════════════════════════

    // DYNAMIC HELPER — Role se message lo
    // ══════════════════════════════════════════

    /**
     * Role ke hisaab se KYC complete message
     * Usage: ProfileMessages::kycCompleted('buyer')
     */
    public static function kycCompleted(string $role): string
    {
        return match($role) {
            'buyer'         => self::BUYER_KYC_COMPLETED,
            'seller'        => self::SELLER_KYC_COMPLETED,
            'delivery_boy'  => self::DELIVERY_KYC_COMPLETED,
            'shopkeeper'    => self::SHOPKEEPER_KYC_COMPLETED,
            default         => 'KYC completed successfully.',
        };
    }

    /**
     * Role ke hisaab se personal info saved message
     * Usage: ProfileMessages::personalInfoSaved('seller')
     */
    public static function personalInfoSaved(string $role): string
    {
        return match($role) {
            'buyer'         => self::BUYER_PERSONAL_INFO_SAVED,
            'seller'        => self::SELLER_PERSONAL_INFO_SAVED,
            'delivery_boy'  => self::DELIVERY_PERSONAL_INFO_SAVED,
            'shopkeeper'    => self::SHOPKEEPER_PERSONAL_INFO_SAVED,
            default         => self::PROFILE_UPDATED,
        };
    }
}