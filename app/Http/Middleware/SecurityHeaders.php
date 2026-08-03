<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security Headers Middleware
 * 
 * Middleware ini menambahkan HTTP security headers untuk melindungi website
 * dari berbagai serangan siber seperti XSS, clickjacking, MIME sniffing, dll.
 */
class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Proteksi XSS (Cross-Site Scripting)
        // Browser akan memblokir deteksi XSS
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Proteksi Clickjacking
        // Mencegah website dimuat dalam iframe/frame oleh website lain
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Proteksi MIME Type Sniffing
        // Browser tidak akan mencoba mendeteksi MIME type selain yang dideklarasikan
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Strict Transport Security (HTTPS Only)
        // Memaksa browser menggunakan HTTPS selama 1 tahun
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Content Security Policy (CSP)
        // Mengontrol resource mana yang boleh dimuat oleh browser
        $csp = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com https://cdn.tailwindcss.com",
            "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com",
            "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
            "img-src 'self' data: https: http:",
            "connect-src 'self'",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ];
        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        // Referrer Policy
        // Mengontrol informasi referrer yang dikirim
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions Policy (Feature Policy)
        // Menonaktifkan fitur browser yang tidak diperlukan
        $permissions = [
            'geolocation=()',
            'microphone=()',
            'camera=()',
            'payment=()',
            'usb=()',
            'magnetometer=()',
            'gyroscope=()',
            'accelerometer=()',
        ];
        $response->headers->set('Permissions-Policy', implode(', ', $permissions));

        // Remove Server Header (menyembunyikan informasi server)
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }
}
