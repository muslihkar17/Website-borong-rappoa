<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

// Reset/create admin1@gmail.com
$admin1 = Admin::where('email', 'admin1@gmail.com')->first() ?? new Admin();
$admin1->name = 'Admin Utama';
$admin1->email = 'admin1@gmail.com';
$admin1->password = Hash::make('KUCING13#@');
$admin1->login_attempts = 0;
$admin1->save();

// Reset/create admin@borongrappoa.id as backup
$admin2 = Admin::where('email', 'admin@borongrappoa.id')->first() ?? new Admin();
$admin2->name = 'Administrator Borong Rappoa';
$admin2->email = 'admin@borongrappoa.id';
$admin2->password = Hash::make('AdminBorongRappoa2026!');
$admin2->login_attempts = 0;
$admin2->save();

RateLimiter::clear('login-attempts:127.0.0.1');

echo "SUCCESS: Admin admin1@gmail.com ready and RateLimiter cleared!\n";
