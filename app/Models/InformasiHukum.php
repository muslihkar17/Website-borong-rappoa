<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiHukum extends Model
{
    use HasFactory;

    protected $table = 'informasi_hukum';

    protected $fillable = [
        'judul',
        'jenis', // peraturan_desa, keputusan_kepala_desa, dokumen_resmi
        'nomor_dokumen',
        'tanggal_ditetapkan',
        'ringkasan',
        'file_dokumen',
        'status', // aktif, tidak_aktif
    ];

    protected $casts = [
        'tanggal_ditetapkan' => 'date',
    ];

    // Scope untuk filter berdasarkan jenis
    public function scopeJenis($query, $jenis)
    {
        return $query->where('jenis', $jenis);
    }

    // Scope untuk filter berdasarkan status aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Accessor untuk format tanggal Indonesia
    public function getTanggalFormatAttribute()
    {
        if (!$this->tanggal_ditetapkan) {
            return null;
        }
        
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $tanggal = $this->tanggal_ditetapkan;
        return $tanggal->day . ' ' . $bulan[$tanggal->month] . ' ' . $tanggal->year;
    }

    // Accessor untuk nama jenis yang lebih user-friendly
    public function getJenisNamaAttribute()
    {
        $jenis_mapping = [
            'peraturan_desa' => 'Peraturan Desa',
            'keputusan_kepala_desa' => 'Keputusan Kepala Desa',
            'dokumen_resmi' => 'Dokumen Resmi',
        ];

        return $jenis_mapping[$this->jenis] ?? $this->jenis;
    }
}
