<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiTokenMiddleware
{
    /**
     * Accepts the token either as an "api_token" field or as a Bearer header.
     */
    public function handle(Request $request, Closure $next)
    {
        $provided = (string) ($request->bearerToken() ?? $request->input('api_token', ''));

        if ($provided === '' || ! $this->isValid($provided)) {
            return response()->json(['error' => 'Invalid API token'], 401);
        }

        return $next($request);
    }

    private function isValid(string $provided): bool
    {
        foreach (config('hm.api_tokens', []) as $token) {
            if (hash_equals($token, $provided)) {
                return true;
            }
        }

        return false;
    }
}
