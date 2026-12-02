<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$variants = \App\Models\ProductVariant::latest()->take(10)->get();
foreach($variants as $v) {
    echo "ID: {$v->id}, Name: {$v->name}, Color: {$v->color}, Size: {$v->size}\n";
}
