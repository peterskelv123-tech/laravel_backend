<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || $user->role !== "1") {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Admins only.',
            ], 403);
        }

        return $next($request);
    }
}
