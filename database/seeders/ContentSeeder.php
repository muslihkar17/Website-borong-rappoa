<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Berita
        $beritaData = [
            [
                'judul' => 'Pembangunan Jalan Desa Fase II Dimulai',
                'kategori' => 'Pembangunan',
                'ringkasan' => 'Pemerintah desa memulai pembangunan jalan desa fase II yang akan menghubungkan 3 dusun utama.',
                'konten' => 'Pemerintah desa memulai pembangunan jalan desa fase II yang akan menghubungkan 3 dusun utama. Proyek ini diharapkan dapat meningkatkan akses mobilitas warga dan memperlancar distribusi hasil pertanian.',
                'tanggal' => now()->subDays(5),
            ],
            [
                'judul' => 'Program Posyandu Balita Sukses Dilaksanakan',
                'kategori' => 'Kesehatan',
                'ringkasan' => 'Kegiatan posyandu balita bulan ini dihadiri oleh 45 balita dengan tingkat partisipasi yang sangat baik.',
                'konten' => 'Kegiatan posyandu balita bulan ini dihadiri oleh 45 balita dengan tingkat partisipasi yang sangat baik. Program ini meliputi penimbangan, imunisasi, dan pemberian vitamin.',
                'tanggal' => now()->subDays(10),
            ],
            [
                'judul' => 'Pelatihan Budidaya Ikan Air Tawar untuk Warga',
                'kategori' => 'Ekonomi',
                'ringkasan' => 'Dinas Perikanan mengadakan pelatihan budidaya ikan air tawar untuk meningkatkan ekonomi masyarakat.',
                'konten' => 'Dinas Perikanan mengadakan pelatihan budidaya ikan air tawar untuk meningkatkan ekonomi masyarakat. Pelatihan ini diikuti oleh 30 warga yang antusias mengembangkan usaha perikanan.',
                'tanggal' => now()->subDays(15),
            ],
        ];

        foreach ($beritaData as $berita) {
            Berita::create($berita);
        }

        // Seed Galeri
        $galeriData = [
            [
                'judul' => 'Upacara 17 Agustus 2024',
                'deskripsi' => 'Peringatan HUT RI ke-79 di lapangan desa',
                'gambar' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800&q=80',
            ],
            [
                'judul' => 'Musyawarah Desa',
                'deskripsi' => 'Musyawarah perencanaan pembangunan desa tahun 2025',
                'gambar' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=800&q=80',
            ],
            [
                'judul' => 'Gotong Royong Bersih Desa',
                'deskripsi' => 'Kegiatan bersih-bersih lingkungan setiap Jumat pagi',
                'gambar' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=800&q=80',
            ],
            [
                'judul' => 'Posyandu Balita',
                'deskripsi' => 'Kegiatan posyandu rutin setiap bulan',
                'gambar' => 'https://images.unsplash.com/photo-1581594549595-35f6edc7b762?w=800&q=80',
            ],
            [
                'judul' => 'Pelatihan Pertanian',
                'deskripsi' => 'Workshop budidaya tanaman organik untuk petani',
                'gambar' => 'https://images.unsplash.com/photo-1560493676-04071c5f467b?w=800&q=80',
            ],
            [
                'judul' => 'Festival Budaya Desa',
                'deskripsi' => 'Pementasan seni dan budaya lokal',
                'gambar' => 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=800&q=80',
            ],
            [
                'judul' => 'Pembagian Bantuan Sosial',
                'deskripsi' => 'Program bantuan untuk warga kurang mampu',
                'gambar' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=800&q=80',
            ],
            [
                'judul' => 'Pelatihan UMKM',
                'deskripsi' => 'Workshop pengembangan usaha mikro desa',
                'gambar' => 'https://images.unsplash.com/photo-1556742111-a301076d9d18?w=800&q=80',
            ],
            [
                'judul' => 'Panen Raya Padi',
                'deskripsi' => 'Syukuran panen raya hasil pertanian desa',
                'gambar' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=800&q=80',
            ],
        ];

        foreach ($galeriData as $galeri) {
            Galeri::create($galeri);
        }
    }
}
