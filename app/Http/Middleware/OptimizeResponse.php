<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizeResponse
{
    /**
     * Handle an incoming request.
     * Middleware untuk mengoptimasi response dengan kompresi dan caching headers
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Skip jika bukan HTML response atau jika dalam mode debug
        if (!$response instanceof Response || config('app.debug')) {
            return $response;
        }

        // Tambahkan cache headers untuk static assets
        $uri = $request->getRequestUri();
        
        // Cache headers untuk asset statis
        if (preg_match('/\.(css|js|jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot)$/i', $uri)) {
            $response->headers->set('Cache-Control', 'public, max-age=31536000'); // 1 tahun
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        }
        
        // Untuk HTML pages, gunakan cache yang lebih pendek
        if ($response->headers->get('Content-Type') === null || 
            str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            $response->headers->set('Cache-Control', 'private, max-age=0, must-revalidate');
        }

        // Tambahkan ETag untuk caching yang lebih efisien
        $content = $response->getContent();
        if ($content) {
            $etag = md5($content);
            $response->headers->set('ETag', '"' . $etag . '"');
            
            // Check If-None-Match header
            if ($request->headers->get('If-None-Match') === '"' . $etag . '"') {
                $response->setStatusCode(304);
                $response->setContent('');
            }
        }

        return $response;
    }
}
