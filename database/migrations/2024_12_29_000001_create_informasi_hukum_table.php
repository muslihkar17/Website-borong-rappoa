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
        Schema::create('informasi_hukum', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('jenis', ['peraturan_desa', 'keputusan_kepala_desa', 'dokumen_resmi']);
            $table->string('nomor_dokumen')->nullable();
            $table->date('tanggal_ditetapkan')->nullable();
            $table->text('ringkasan');
            $table->string('file_dokumen')->nullable(); // Path ke file PDF
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informasi_hukum');
    }
};
