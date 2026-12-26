<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* Only the API of the website may ask, with the secret key both sides have (WEBSITE_KEY) */
class WebsiteOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = (string) config('website.key');
        // A short key could be guessed, so it does not count
        $isRight = strlen($key) >= 32 && hash_equals($key, (string) $request->header('X-Dashboard-Key'));

        return $isRight ? $next($request) : response()->json(['message' => 'Not allowed'], 401);
    }
}
