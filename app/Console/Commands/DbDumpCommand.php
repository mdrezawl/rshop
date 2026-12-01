<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DbDumpCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:dump-final';
    protected $description = 'Dump database to final.sql';

    public function handle()
    {
        $database = config('database.connections.mysql.database');
        $this->info("Dumping database: $database");

        try {
            $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
            $db_key = "Tables_in_" . $database;
            
            $fp = fopen(base_path('final.sql'), 'w');
            
            // Add some headers
            fwrite($fp, "-- Database Dump: $database\n");
            fwrite($fp, "-- Generated at: " . now() . "\n\n");
            fwrite($fp, "SET FOREIGN_KEY_CHECKS=0;\n\n");

            foreach ($tables as $table) {
                $tableName = $table->$db_key;
                $this->line("Dumping table: $tableName");
                
                $createTable = \Illuminate\Support\Facades\DB::select("SHOW CREATE TABLE `$tableName`")[0]->{'Create Table'};
                fwrite($fp, "\n\nDROP TABLE IF EXISTS `$tableName`;\n");
                fwrite($fp, "$createTable;\n\n");
                
                \Illuminate\Support\Facades\DB::table($tableName)->chunk(100, function($rows) use ($fp, $tableName) {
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
                });
            }
            
            fwrite($fp, "\nSET FOREIGN_KEY_CHECKS=1;\n");
            fclose($fp);
            $this->info("Success! final.sql created at " . base_path('final.sql'));
            return 0;
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return 1;
        }
    }
}
