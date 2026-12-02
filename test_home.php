<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$start = microtime(true);
$request = Illuminate\Http\Request::create('/', 'GET');
$response = $kernel->handle($request);

$time = microtime(true) - $start;
echo "Time taken: " . round($time, 4) . " seconds\n";
echo "Response Status: " . $response->getStatusCode() . "\n";
