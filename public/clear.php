<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);
    
try {
    echo "🔄 Clearing caches...<br><br>";
    
    Illuminate\Support\Facades\Artisan::call('config:clear');
    echo "✅ Config cache cleared<br>";
    
    Illuminate\Support\Facades\Artisan::call('cache:clear');
    echo "✅ Application cache cleared<br>";
    
    Illuminate\Support\Facades\Artisan::call('route:clear');
    echo "✅ Route cache cleared<br>";
    
    Illuminate\Support\Facades\Artisan::call('view:clear');
    echo "✅ View cache cleared<br>";
    
    Illuminate\Support\Facades\Artisan::call('optimize:clear');
    echo "✅ Optimization cache cleared<br>";
    
    echo "<br>✅ ALL CACHE CLEARED SUCCESSFULLY!";
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage();
}

$kernel->terminate($request, $response);
