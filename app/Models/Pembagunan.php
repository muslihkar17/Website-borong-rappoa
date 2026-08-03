<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasPublikasiCache;

class Pembagunan extends Model
{
    use HasFactory, HasPublikasiCache;

    protected $table = 'pembagunan';

    protected $fillable = [
        'judul',
        'kategori',
        'ringkasan',
        'konten',
        'file_url',
        'nama_file_asli',
        'gambar',
        'tanggal_publikasi',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];
}
