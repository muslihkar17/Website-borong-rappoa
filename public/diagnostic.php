<?php
// File untuk diagnostic error di production
// Akses: https://desalekopancingmaros.com/diagnostic.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Diagnostic Tool - Desa Lekopancing</h1>";
echo "<hr>";

// 1. Check PHP Version
echo "<h2>1. PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Required: >= 8.1<br>";
echo (version_compare(phpversion(), '8.1.0', '>=')) ? "✅ PHP version OK<br>" : "❌ PHP version too old<br>";
echo "<hr>";

// 2. Check Laravel
echo "<h2>2. Laravel</h2>";
try {
    require __DIR__.'/../vendor/autoload.php';
    $app = require_once __DIR__.'/../bootstrap/app.php';
    echo "✅ Laravel bootstrapped successfully<br>";
    
    // Check Laravel version
    echo "Laravel Version: " . app()->version() . "<br>";
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
}
echo "<hr>";

// 3. Check Environment
echo "<h2>3. Environment</h2>";
echo "Environment: " . (file_exists(__DIR__.'/../.env') ? '✅ .env exists' : '❌ .env NOT FOUND') . "<br>";
echo "APP_KEY: " . (getenv('APP_KEY') ?: env('APP_KEY') ?: '❌ NOT SET') . "<br>";
echo "<hr>";

// 4. Check Database Connection
echo "<h2>4. Database Connection</h2>";
try {
    $pdo = new PDO(
        'mysql:host=' . (getenv('DB_HOST') ?: '127.0.0.1'),
        getenv('DB_USERNAME') ?: 'root',
        getenv('DB_PASSWORD') ?: ''
    );
    echo "✅ Database connection OK<br>";
} catch (\PDOException $e) {
    echo "❌ Database connection FAILED: " . $e->getMessage() . "<br>";
}
echo "<hr>";

// 5. Check Required Extensions
echo "<h2>5. PHP Extensions</h2>";
$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'json', 'curl'];
foreach ($required as $ext) {
    echo $ext . ": " . (extension_loaded($ext) ? "✅" : "❌") . "<br>";
}
echo "<hr>";

// 6. Check File Permissions
echo "<h2>6. File Permissions</h2>";
$paths = [
    'storage/framework' => __DIR__.'/../storage/framework',
    'storage/logs' => __DIR__.'/../storage/logs',
    'bootstrap/cache' => __DIR__.'/../bootstrap/cache',
];

foreach ($paths as $name => $path) {
    echo $name . ": ";
    if (is_writable($path)) {
        echo "✅ Writable<br>";
    } else {
        echo "❌ NOT WRITABLE (chmod 775 needed)<br>";
    }
}
echo "<hr>";

// 7. Check Routes
echo "<h2>7. Routes Check</h2>";
try {
    $app = require_once __DIR__.'/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    $routes = app('router')->getRoutes();
    echo "✅ Total routes: " . count($routes) . "<br>";
    
    // Check if our new routes exist
    $checkRoutes = ['beranda', 'admin.video.create'];
    foreach ($checkRoutes as $routeName) {
        $route = app('router')->getRoutes()->getByName($routeName);
        echo $routeName . ": " . ($route ? "✅" : "❌") . "<br>";
    }
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
}
echo "<hr>";

// 8. Check Database Tables
echo "<h2>8. Database Tables</h2>";
try {
    $pdo = new PDO(
        'mysql:host=' . (getenv('DB_HOST') ?: '127.0.0.1') . ';dbname=' . (getenv('DB_DATABASE') ?: ''),
        getenv('DB_USERNAME') ?: 'root',
        getenv('DB_PASSWORD') ?: ''
    );
    
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Total tables: " . count($tables) . "<br>";
    
    // Check if video_pengenalan table exists
    echo "video_pengenalan table: " . (in_array('video_pengenalan', $tables) ? "✅ EXISTS" : "❌ NOT FOUND - Run migration!") . "<br>";
    
    echo "<br><strong>All tables:</strong><br>";
    foreach ($tables as $table) {
        echo "- " . $table . "<br>";
    }
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
}
echo "<hr>";

// 9. Check Recent Errors (if log file exists)
echo "<h2>9. Recent Errors</h2>";
$logFile = __DIR__.'/../storage/logs/laravel.log';
if (file_exists($logFile)) {
    $logs = file_get_contents($logFile);
    $lines = explode("\n", $logs);
    $recent = array_slice($lines, -50); // Last 50 lines
    
    echo "<pre style='background: #f5f5f5; padding: 10px; max-height: 300px; overflow-y: scroll;'>";
    echo htmlspecialchars(implode("\n", $recent));
    echo "</pre>";
} else {
    echo "❌ No log file found at: " . $logFile . "<br>";
}
echo "<hr>";

echo "<h2>✅ Diagnostic Complete</h2>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>If table 'video_pengenalan' not found, run: <a href='/migrate.php'>migrate.php</a></li>";
echo "<li>Clear cache: <a href='/clear.php'>clear.php</a></li>";
echo "<li>Check error logs above for specific issues</li>";
echo "</ol>";

echo "<hr>";
echo "<p style='color: red;'><strong>⚠️ IMPORTANT: Delete this file after debugging!</strong></p>";
