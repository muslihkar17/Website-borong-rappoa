<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Security Middleware - Global Protection
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->append(\App\Http\Middleware\SanitizeInput::class);
        
        // Optimasi Response - Caching & Compression
        $middleware->append(\App\Http\Middleware\OptimizeResponse::class);
        
        // Rate Limiting - Proteksi dari brute force dan DDoS
        $middleware->throttleApi();
        // Redis dinonaktifkan karena belum terinstall di server
        // $middleware->throttleWithRedis();
        
        // Middleware Aliases
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
