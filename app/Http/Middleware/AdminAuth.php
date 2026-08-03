<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if admin is authenticated
        if (!session()->has('admin_authenticated') || !session()->get('admin_authenticated')) {
            return redirect()->route('admin.login')
                ->with('error', 'Anda harus login terlebih dahulu.');
        }

        // Check session timeout (1 hour of inactivity)
        $lastActivity = session()->get('last_activity', 0);
        $timeout = 3600; // 1 hour in seconds
        
        if (time() - $lastActivity > $timeout) {
            session()->flush();
            return redirect()->route('admin.login')
                ->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        // Update last activity time
        session()->put('last_activity', time());

        // Security headers
        $response = $next($request);
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}
