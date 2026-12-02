<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$start = microtime(true);
try {
    $c = new \App\Http\Controllers\HomeController();
    $c->index();
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
