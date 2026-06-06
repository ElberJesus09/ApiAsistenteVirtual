<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $configuredToken = config('ai.api_token');
        $requestToken = $request->bearerToken() ?: $request->header('X-API-Token');

        if (! $configuredToken || ! $requestToken || ! hash_equals($configuredToken, $requestToken)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        return $next($request);
    }
}
