<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
{
    $user = auth('api')->user(); // 🔥 IMPORTANT FIX

    if (!$user || !$user->hasAnyRole($roles)) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.'
        ], 403);
    }

    return $next($request);
}
}