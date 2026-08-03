<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasPublikasiCache;

class Infografis extends Model
{
    use HasFactory, HasPublikasiCache;

    protected $table = 'infografis';

    protected $fillable = [
        'judul',
        'tahun',
        'ringkasan',
        'file_url',
        'nama_file_asli',
        'tanggal_publikasi',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];
}
