<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

try {
    $columns = Schema::getColumnListing('products');
    echo "Columns: " . implode(', ', $columns) . "\n";
    
    // Also check if categories table exists
    $categories = DB::table('categories')->get(['id', 'name']);
    echo "Categories: " . $categories->count() . "\n";
    foreach($categories as $cat) {
        echo "- ID: {$cat->id}, Name: {$cat->name}\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
