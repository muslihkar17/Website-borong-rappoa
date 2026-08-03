<?php

use Illuminate\Support\Facades\Artisan;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

try {
    echo "🔄 Running migrations...\n\n";
    
    Artisan::call('migrate', ['--force' => true]);
    
    echo "✅ MIGRATION COMPLETED SUCCESSFULLY!\n\n";
    echo Artisan::output();
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage();
    echo "\n\nStack trace:\n";
    echo $e->getTraceAsString();
}
