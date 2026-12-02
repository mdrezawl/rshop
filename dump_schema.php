<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$tables = DB::select('SHOW TABLES');
$schemas = [];
foreach ($tables as $table) {
    $tableName = array_values((array)$table)[0];
    $schemas[$tableName] = Schema::getColumnListing($tableName);
}

echo json_encode($schemas, JSON_PRETTY_PRINT);
