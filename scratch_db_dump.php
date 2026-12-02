<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Bootstrap Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$database = config('database.connections.mysql.database');
$username = config('database.connections.mysql.username');
$password = config('database.connections.mysql.password');
$host = config('database.connections.mysql.host');
$port = config('database.connections.mysql.port');

echo "Dumping database: $database\n";

// Use mysqldump if possible, but we'll try to find the binary again or use the one we found
$mysqldump = '/Applications/XAMPP/xamppfiles/bin/mysqldump';
if (!file_exists($mysqldump)) {
    $mysqldump = 'mysqldump';
}

$command = sprintf(
    '%s --host=%s --port=%s -u %s %s %s > final.sql',
    $mysqldump,
    escapeshellarg($host),
    escapeshellarg($port),
    escapeshellarg($username),
    ($password ? '-p' . escapeshellarg($password) : ''),
    escapeshellarg($database)
);

// Force TCP connection in the command string by using 127.0.0.1 instead of localhost if needed
// but Laravel config already has it.

echo "Running command: $command\n";
system($command, $returnVar);

if ($returnVar === 0) {
    echo "Success! final.sql created.\n";
} else {
    echo "Error! Exit code: $returnVar\n";
    
    // Fallback: simple PHP dump (schema only or basic data if possible)
    echo "Attempting fallback PHP dump...\n";
    $tables = DB::select('SHOW TABLES');
    $db_key = "Tables_in_" . $database;
    
    $fp = fopen('final.sql', 'w');
    foreach ($tables as $table) {
        $tableName = $table->$db_key;
        $createTable = DB::select("SHOW CREATE TABLE `$tableName`")[0]->{'Create Table'};
        fwrite($fp, "\n\n$createTable;\n\n");
        
        $rows = DB::table($tableName)->get();
        foreach ($rows as $row) {
            $rowArray = (array)$row;
            $columns = array_keys($rowArray);
            $values = array_values($rowArray);
            
            $sql = sprintf(
                "INSERT INTO `%s` (`%s`) VALUES (%s);\n",
                $tableName,
                implode("`, `", $columns),
                implode(", ", array_map(function($v) {
                    if ($v === null) return 'NULL';
                    return "'" . addslashes($v) . "'";
                }, $values))
            );
            fwrite($fp, $sql);
        }
    }
    fclose($fp);
    echo "Fallback success! final.sql created via PHP.\n";
}
