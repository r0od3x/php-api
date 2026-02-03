<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->input('api_token') !== 'BRAND_ABC_123') {
            return response()->json(['error' => 'Invalid API token'], 401);
        }

        return $next($request);
    }
}
