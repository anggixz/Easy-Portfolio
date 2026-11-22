<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request and apply OWASP-recommended security headers.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Mitigate clickjacking attacks (OWASP A05)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Prevent MIME type sniffing (OWASP A05)
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Mitigate cross-origin information leakage
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Restrict unnecessary browser device capabilities
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Suppress PHP information disclosure
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
