<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
try {
    $results = \DB::select('SHOW PROCESSLIST');
    foreach($results as $r) {
        if ($r->Time > 10) {
            echo "ID: {$r->Id}, Time: {$r->Time}, State: {$r->State}, Info: {$r->Info}\n";
        }
    }
} catch (\Exception $e) {
    echo $e->getMessage();
}
