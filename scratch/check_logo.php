<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$setting = \App\Models\Setting::first();
echo "Logo: " . ($setting ? $setting->logo : "NULL") . "\n";
echo "Public Path: " . public_path('storage/' . ($setting ? $setting->logo : "")) . "\n";
echo "Storage Path: " . storage_path('app/public/' . ($setting ? $setting->logo : "")) . "\n";
