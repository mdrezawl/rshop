<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__ . '/../vendor/autoload.php';

// Auto-setup environment for fresh installs (e.g. Unzip on server)
// This ensures APP_KEY exists so Laravel can boot and reach the Installer middleware
$envPath = __DIR__ . '/../.env';
$examplePath = __DIR__ . '/../.env.example';

if (!file_exists($envPath) && file_exists($examplePath)) {
    @copy($examplePath, $envPath);
}

if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);

    // If APP_KEY is missing or empty, generate one
    if (!preg_match('/^APP_KEY=(.{5,})/m', $envContent)) {
        try {
            $key = 'base64:' . base64_encode(random_bytes(32));
            if (strpos($envContent, 'APP_KEY=') !== false) {
                $envContent = preg_replace('/^APP_KEY=(.*)$/m', 'APP_KEY=' . $key, $envContent);
            } else {
                $envContent .= "\nAPP_KEY=" . $key . "\n";
            }
            @file_put_contents($envPath, $envContent);
        } catch (\Exception $e) {
            // If we can't write, we continue and let Laravel fail naturally or the Installer catch permissions
        }
    }
}

// Ensure storage directories exist
$storageDirs = [
    __DIR__ . '/../storage/framework/sessions',
    __DIR__ . '/../storage/framework/views',
    __DIR__ . '/../storage/framework/cache',
    __DIR__ . '/../storage/logs',
    __DIR__ . '/../bootstrap/cache',
];

foreach ($storageDirs as $dir) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Bootstrap Laravel and handle the request...
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
