<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ContentSecurityPolicy
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only add CSP in production, allow eval in development
        if (app()->environment('production')) {
            $response->headers->set('Content-Security-Policy',
                "default-src 'self'; " .
                "script-src 'self' 'unsafe-inline' cdn.tailwindcss.com; " .
                "style-src 'self' 'unsafe-inline' fonts.googleapis.com; " .
                "img-src 'self' data: https:; " .
                "font-src 'self' data: fonts.gstatic.com; " .
                "connect-src 'self'; " .
                "object-src 'none'; " .
                "base-uri 'self'; " .
                "form-action 'self';"
            );
        } else {
            // In development, allow eval for Vite HMR
            $response->headers->set('Content-Security-Policy',
                "default-src 'self'; " .
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' cdn.tailwindcss.com; " .
                "style-src 'self' 'unsafe-inline' fonts.googleapis.com; " .
                "img-src 'self' data: https:; " .
                "font-src 'self' data: fonts.gstatic.com; " .
                "connect-src 'self' ws: wss:; " .
                "object-src 'none'; " .
                "base-uri 'self'; " .
                "form-action 'self';"
            );
        }

        return $response;
    }
}