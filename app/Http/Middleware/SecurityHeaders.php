<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        View::share('cspNonce', $nonce);

        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if (! app()->isProduction()) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        }

        if ($request->isSecure() || app()->isProduction()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $isApiDocs = $request->is('api/docs');
        $scriptSrc = $isApiDocs
            ? "'self' 'nonce-{$nonce}' https://unpkg.com"
            : "'self' 'nonce-{$nonce}'";
        $styleSrc = $isApiDocs
            ? "'self' 'unsafe-inline' https://unpkg.com https://fonts.googleapis.com"
            : "'self' 'unsafe-inline' https://fonts.googleapis.com";
        $connectSrc = $isApiDocs
            ? "'self' https://unpkg.com"
            : "'self'";

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src {$scriptSrc}",
            "style-src {$styleSrc}",
            "font-src 'self' https://fonts.gstatic.com data:",
            "img-src 'self' data: https:",
            "connect-src {$connectSrc}",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);

        $headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
