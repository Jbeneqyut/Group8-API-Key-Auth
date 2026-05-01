<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ApiKey;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-KEY');

        if (!$apiKey) {
            return response()->json([
                'message' => 'API key is missing'
            ], 401);
        }

        $key = ApiKey::where('key', $apiKey)
                     ->where('is_active', true)
                     ->first();

        if (!$key) {
            return response()->json([
                'message' => 'Invalid or inactive API key'
            ], 403);
        }

        return $next($request);
    }
}