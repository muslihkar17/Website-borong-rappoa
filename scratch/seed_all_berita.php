<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Berita;

Berita::truncate();

Berita::create([
    'judul' => 'Jam Pelayanan Kantor Kelurahan Borong Rappoa Murni & Cepat',
    'kategori' => 'Pelayanan Publik',
    'tanggal_kegiatan' => '2026-08-01',
    'ringkasan' => 'Informasi jam operasional pelayanan administrasi kependudukan dan surat-menyurat di Kantor Kelurahan Borong Rappoa, Kecamatan Kindang.',
    'konten' => '<p>Kantor Kelurahan Borong Rappoa berkomitmen memberikan pelayanan administrasi yang cepat, ramah, dan transparan bagi seluruh warga kelurahan.</p><p>Jam Pelayanan: Senin - Jumat (08:00 - 16:00 WITA).</p>',
    'tanggal' => now(),
    'gambar' => '1785731722_Screenshot2026-08-02231137.png',
]);

Berita::create([
    'judul' => 'Sosialisasi Program Kerja KKN-T Gelombang 116 Universitas Hasanuddin',
    'kategori' => 'KKN-T 116 UNHAS',
    'tanggal_kegiatan' => '2026-08-02',
    'ringkasan' => 'Pemaparan 2 program kerja kelompok unggulan (ECO-PRESS dan Digitalisasi UMKM Kopi) serta program individu mahasiswa KKN 116 UNHAS.',
    'konten' => '<p>Mahasiswa KKN-T Gelombang 116 UNHAS di Kelurahan Borong Rappoa telah melaksanakan sosialisasi program kerja kepada pemerintah kelurahan dan tokoh masyarakat.</p>',
    'tanggal' => now(),
    'gambar' => '1785728090_Screenshot2026-08-01170042.png',
]);

Berita::create([
    'judul' => 'Inovasi Alat Press Botol ECO-PRESS dan Pemberdayaan Kopi Kindang',
    'kategori' => 'Inovasi & UMKM',
    'tanggal_kegiatan' => '2026-08-03',
    'ringkasan' => 'Pengembangan inovasi fasilitas pengelolaan sampah anorganik desa dan pendampingan pemasaran e-commerce kopi pegunungan Kindang Borong Rappoa.',
    'konten' => '<p>Melalui kolaborasi mahasiswa KKN-T 116 UNHAS, Kelurahan Borong Rappoa meluncurkan fasilitas ECO-PRESS dan platform e-commerce kopi lokal.</p>',
    'tanggal' => now(),
    'gambar' => '1785722430_IMG-20240611-WA0053.jpg',
]);

echo "SUCCESS: All berita seeded with images!";
