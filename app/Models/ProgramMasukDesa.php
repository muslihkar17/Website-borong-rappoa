<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasPublikasiCache;

class ProgramMasukDesa extends Model
{
    use HasFactory, HasPublikasiCache;

    protected $table = 'program_masuk_desa';

    protected $fillable = [
        'judul',
        'kategori',
        'ringkasan',
        'konten',
        'file_url',        'nama_file_asli',        'tanggal_publikasi',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];
}
