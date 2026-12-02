<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = App\Models\Product::orderBy('id', 'desc')->take(5)->get();
foreach($products as $p) {
    echo "ID: " . $p->id . "\n";
    echo "Image: " . $p->image . "\n";
    echo "MainImage: " . $p->mainImage . "\n";
    echo "-------------\n";
}
