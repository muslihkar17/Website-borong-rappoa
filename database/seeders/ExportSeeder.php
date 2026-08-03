<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Export current database to SQL file
        $tables = ['admins', 'berita', 'galeri'];
        $sqlFile = database_path('export-data.sql');
        
        $sql = "-- Database Export for Hostinger\n";
        $sql .= "-- Generated: " . now() . "\n\n";
        
        foreach ($tables as $table) {
            $data = DB::table($table)->get();
            
            if ($data->isEmpty()) {
                continue;
            }
            
            $sql .= "-- Table: {$table}\n";
            $sql .= "TRUNCATE TABLE `{$table}`;\n\n";
            
            foreach ($data as $row) {
                $columns = array_keys((array)$row);
                $values = array_map(function($val) {
                    if (is_null($val)) return 'NULL';
                    return "'" . addslashes($val) . "'";
                }, array_values((array)$row));
                
                $sql .= "INSERT INTO `{$table}` (`" . implode('`, `', $columns) . "`) VALUES (";
                $sql .= implode(', ', $values);
                $sql .= ");\n";
            }
            
            $sql .= "\n";
        }
        
        file_put_contents($sqlFile, $sql);
        
        $this->command->info("✅ Database exported to: {$sqlFile}");
        $this->command->info("📊 Total tables exported: " . count($tables));
    }
}
