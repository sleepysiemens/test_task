<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestToken = $request->header('Authorization');

        if ($requestToken !== env('API_TOKEN')) {
            abort(401);
        }

        return $next($request);
    }
}
