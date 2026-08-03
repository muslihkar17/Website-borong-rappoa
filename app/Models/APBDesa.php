<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasPublikasiCache;

class APBDesa extends Model
{
    use HasFactory, HasPublikasiCache;

    protected $table = 'apb_desa';

    protected $fillable = [
        'judul',
        'tahun',
        'ringkasan',
        'konten',
        'file_url',
        'nama_file_asli',
        'tanggal_publikasi',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];
}
