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
        Schema::create('data_desa_docs', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('tahun', 4)->nullable();
            $table->text('ringkasan')->nullable();
            $table->string('file_url')->nullable();
            $table->string('nama_file_asli')->nullable();
            $table->date('tanggal_publikasi')->nullable();
            $table->timestamps();
            
            $table->index('tahun');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_desa_docs');
    }
};
