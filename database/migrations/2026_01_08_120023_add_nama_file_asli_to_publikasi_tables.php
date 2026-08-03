<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'apb_desa',
            'realisasi_apb',
            'rpjmdes',
            'rkpd',
            'transparansi',
            'program_masuk_desa',
            'pembagunan',
        ];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    if (!Schema::hasColumn($table->getTable(), 'nama_file_asli')) {
                        $table->string('nama_file_asli')->nullable()->after('file_url');
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'apb_desa',
            'realisasi_apb',
            'rpjmdes',
            'rkpd',
            'transparansi',
            'program_masuk_desa',
            'pembagunan',
        ];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    if (Schema::hasColumn($table->getTable(), 'nama_file_asli')) {
                        $table->dropColumn('nama_file_asli');
                    }
                });
            }
        }
    }
};
