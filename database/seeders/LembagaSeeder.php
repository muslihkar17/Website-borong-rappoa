<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LembagaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lembagaList = [
            [
                'nama' => 'BPD (Badan Permusyawaratan Desa)',
                'slug' => 'bpd',
                'deskripsi' => 'Badan Permusyawaratan Desa (BPD) adalah lembaga yang melaksanakan fungsi pemerintahan yang anggotanya merupakan wakil dari penduduk Desa berdasarkan keterwakilan wilayah dan ditetapkan secara demokratis.',
                'urutan' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'LPMD (Lembaga Pemberdayaan Masyarakat Desa)',
                'slug' => 'lpmd',
                'deskripsi' => 'Lembaga Pemberdayaan Masyarakat Desa (LPMD) adalah lembaga kemasyarakatan yang berfungsi sebagai wadah partisipasi masyarakat dalam pembangunan desa.',
                'urutan' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'BUMDes (Badan Usaha Milik Desa)',
                'slug' => 'bumdes',
                'deskripsi' => 'Badan Usaha Milik Desa (BUMDes) adalah badan usaha yang seluruh atau sebagian besar modalnya dimiliki oleh Desa.',
                'urutan' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Kader Posyandu',
                'slug' => 'kader-posyandu',
                'deskripsi' => 'Kader Posyandu adalah relawan yang dipilih oleh masyarakat untuk membantu pelaksanaan kegiatan Posyandu.',
                'urutan' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'PKK (Pemberdayaan Kesejahteraan Keluarga)',
                'slug' => 'pkk',
                'deskripsi' => 'Pemberdayaan Kesejahteraan Keluarga (PKK) adalah organisasi kemasyarakatan yang memberdayakan wanita.',
                'urutan' => 5,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'RT / RW',
                'slug' => 'rt-rw',
                'deskripsi' => 'Rukun Tetangga (RT) dan Rukun Warga (RW) adalah organisasi masyarakat yang diakui dan dibina oleh pemerintah.',
                'urutan' => 6,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'PATBM (Perlindungan Anak Terpadu Berbasis Masyarakat)',
                'slug' => 'patbm',
                'deskripsi' => 'Perlindungan Anak Terpadu Berbasis Masyarakat (PATBM) adalah gerakan perlindungan anak.',
                'urutan' => 7,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Karang Taruna',
                'slug' => 'karang-taruna',
                'deskripsi' => 'Karang Taruna adalah organisasi sosial kemasyarakatan sebagai wadah pengembangan generasi muda.',
                'urutan' => 8,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Pemuda Siaga Bencana',
                'slug' => 'pemuda-siaga-bencana',
                'deskripsi' => 'Pemuda Siaga Bencana adalah kelompok pemuda yang dilatih untuk menghadapi situasi darurat.',
                'urutan' => 9,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Satlinmas (Satuan Perlindungan Masyarakat)',
                'slug' => 'satlinmas',
                'deskripsi' => 'Satuan Perlindungan Masyarakat (Satlinmas) adalah organisasi yang membantu menjaga keamanan.',
                'urutan' => 10,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('lembaga')->insert($lembagaList);
    }
}
