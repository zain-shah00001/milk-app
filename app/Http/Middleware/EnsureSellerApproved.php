<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSellerApproved
{
    public function handle(Request $request, Closure $next)
    {
        $profile = auth()->user()->sellerProfile;

        if (!$profile || $profile->approval_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is pending admin approval.',
                'code'    => 'SELLER_NOT_APPROVED',
            ], 403);
        }
        return $next($request);
    }
}