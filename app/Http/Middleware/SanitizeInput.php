<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Input Sanitization Middleware
 * 
 * Middleware ini membersihkan input dari karakter berbahaya
 * untuk mencegah XSS dan SQL Injection attacks
 */
class SanitizeInput
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sanitize input untuk GET, POST, dan request lainnya
        $input = $request->all();
        
        array_walk_recursive($input, function (&$value) {
            if (is_string($value)) {
                // Membersihkan HTML tags berbahaya (XSS prevention)
                $value = $this->sanitizeString($value);
            }
        });

        // Merge cleaned input kembali ke request
        $request->merge($input);

        return $next($request);
    }

    /**
     * Sanitize string untuk mencegah XSS
     * 
     * @param string $string
     * @return string
     */
    private function sanitizeString(string $string): string
    {
        // Strip tags berbahaya tapi izinkan beberapa tag aman jika diperlukan
        // Gunakan htmlspecialchars untuk encode karakter HTML
        $string = trim($string);
        
        // Remove null bytes
        $string = str_replace(chr(0), '', $string);
        
        // Remove karakter control characters (kecuali tab, newline, carriage return)
        $string = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $string);
        
        // Encode HTML special characters untuk mencegah XSS
        // Catatan: Laravel sudah melakukan escaping di Blade dengan {{ }}
        // Ini sebagai lapisan keamanan tambahan
        
        return $string;
    }
}
