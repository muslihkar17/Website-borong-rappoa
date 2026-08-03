<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $fillable = [
        'judul',
        'kategori',
        'ringkasan',
        'konten',
        'tanggal',
        'tanggal_kegiatan',
        'gambar',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tanggal_kegiatan' => 'date',
    ];
}
