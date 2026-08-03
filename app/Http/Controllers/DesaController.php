<?php

namespace App\Http\Controllers;

use App\Models\Berita;

use App\Models\VideoPengenalan;
use App\Models\InformasiHukum;
use App\Models\HeroSlider;
use App\Models\APBDesa;
use App\Models\RealisasiAPB;
use App\Models\RPJMDES;
use App\Models\RKPD;
use App\Models\Transparansi;
use App\Models\ProgramMasukDesa;
use App\Models\Pembagunan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class DesaController extends Controller
{
    /**
     * Data master untuk website Kelurahan Borong Rappoa
     * Cache 1 jam karena data statis (tidak berubah-ubah)
     */
    public function getDataDesa()
    {
        return Cache::remember('data_desa_master', 3600, function () {
            $customStats = Cache::get('custom_kependudukan_stats', [
                'total_penduduk' => 6125,
                'total_kk' => 1853,
                'total_rt' => 14,
                'total_lingkungan' => 4,
            ]);

            // Data Lengkap Kelurahan Borong Rappoa, Kecamatan Tanralili, Kabupaten Maros
            $data = [
            'desa' => [
                'nama' => 'Kelurahan Borong Rappoa',
                'kecamatan' => 'Kindang',
                'kabupaten' => 'Bulukumba',
                'provinsi' => 'Sulawesi Selatan',
                'alamat' => 'Jalan Anoa No. 17, Borong Rappoa, Kecamatan Kindang, Kabupaten Bulukumba, Sulawesi Selatan',
                'kodepos' => '92517',
                'telepon' => '085211428100',
                'email' => 'borongrappoakelurahan@gmail.com',
                'website' => 'https://www.borongrappoa.com/',
                'luas_wilayah' => '18,29 km²',
                'batas_wilayah' => [
                    'utara' => 'Desa Sudirman, Desa Damai, dan Desa Toddopulia',
                    'selatan' => 'Desa Purnakarya',
                    'timur' => 'Desa Pucak (Kecamatan Tompobulu)',
                    'barat' => 'Desa Kurusumange',
                ],
                'orbitrasi' => [
                    'kecamatan' => ['nama' => 'Borong (Pusat Kec. Tanralili)', 'jarak' => '5 km'],
                    'kabupaten' => ['nama' => 'Turikale (Pusat Kab. Maros)', 'jarak' => '13 km'],
                    'provinsi' => ['nama' => 'Makassar (Pusat Prov. Sulsel)', 'jarak' => '17 km'],
                ],
            ],
            'profil' => [
                'sejarah' => "Asal-Usul Nama\nNama Borong Rappoa berasal dari bahasa Konjo, bahasa daerah yang dominan digunakan di wilayah tersebut:\n• Borong: Berarti hutan.\n• Rappoa: Berarti pinang.\nSecara harfiah, nama ini merujuk pada sejarah wilayah tersebut yang dahulunya merupakan kawasan hutan yang banyak ditumbuhi oleh pohon pinang.\n\nPembentukan dan Penduduk Awal\nPemukiman di Borong Rappoa diperkirakan mulai terbentuk pada awal tahun 1900-an. Penduduk awal yang mendiami wilayah ini merupakan migran dari etnis Bugis dan Makassar yang berasal dari Kabupaten Sinjai dan Gowa. Sejak awal kedatangannya, masyarakat di sana menggantungkan hidup pada sektor pertanian dan pemanfaatan lahan hutan.\n\nKondisi Geografis dan Pertanian\nBorong Rappoa terletak di Kecamatan Kindang, Kabupaten Bulukumba. Wilayah ini berada di ketinggian sekitar 600 hingga 1.500 mdpl, menjadikannya daerah pegunungan dengan udara yang sejuk.\nKarena letaknya di dataran tinggi, kelurahan ini berkembang menjadi pusat agrikultur yang menghasilkan:\n• Kopi: Merupakan komoditas unggulan dengan merek lokal seperti Kopi Na’na dan Kawali.\n• Cengkeh, Padi, dan Porang: Tanaman produksi utama yang menopang ekonomi warga.",
                
                'visi' => 'Mewujudkan Tata Kelola Pemerintahan Kelurahan Borong Rappoa yang Baik dan Bersih Guna Terciptanya Kehidupan Masyarakat Kelurahan yang Makmur, Sejahtera, Religius, dan Inovatif.',
                
                'misi' => [
                    'Meningkatkan tata kelola pemerintahan yang baik dan bersih (Good Governance & Clean Governance).',
                    'Mewujudkan pelayanan publik dan masyarakat yang efektif, efisien, dan transparan dengan sarana dan prasarana yang memadai.',
                    'Meningkatkan kerja sama antara perangkat kelurahan dengan Bhabinkamtibmas dan Babinsa selaku pilar utama terciptanya kondisi masyarakat yang aman dan rukun dalam kehidupan bermasyarakat.',
                    'Meningkatkan pembangunan sarana infrastruktur dan kesejahteraan masyarakat yang merata di setiap lingkungan.',
                    'Menyelenggarakan sistem pemerintahan Kelurahan Borong Rappoa secara transparan, terbuka, dan akuntabel dengan SDM yang memadai dan bertanggung jawab sesuai perundang-undangan.',
                    'Meningkatkan perekonomian dan pertanian masyarakat dengan fasilitas pertanian yang cukup serta pendampingan berupa penyuluhan khusus kepada petani, wiraswasta, dan UMKM.',
                    'Meningkatkan pembinaan keagamaan dan kegiatan majelis-majelis taklim.',
                ],
            ],
            
            'statistik' => [
                'jumlah_penduduk' => number_format($customStats['total_penduduk'] ?? 6125, 0, ',', '.') . ' jiwa',
                'jumlah_kk' => number_format($customStats['total_kk'] ?? 1853, 0, ',', '.') . ' KK',
                'jumlah_dusun' => ($customStats['total_lingkungan'] ?? 4) . ' Lingkungan',
                'jumlah_rt' => ($customStats['total_rt'] ?? 14) . ' RT',
                'jumlah_rw' => '5 RW',
                'laki_laki' => '2.176 jiwa',
                'perempuan' => '2.288 jiwa',
                'kepadatan' => '465,07 jiwa/km²',
                'rasio_jk' => '98,16',
                'tahun_data' => '2025',
                'deskripsi' => 'Kelurahan Borong Rappoa memiliki luas 18,29 km² dan penduduk berjumlah ' . number_format($customStats['total_penduduk'] ?? 6125, 0, ',', '.') . ' jiwa.',
            ],
            
            'demografi' => [
                [
                    'kategori' => 'Usia Produktif (15-64 tahun)',
                    'jumlah' => '2.456 jiwa',
                    'persentase' => '63.8%',
                    'icon' => 'ðŸ‘¨â€ðŸ’¼',
                ],
                [
                    'kategori' => 'Usia Sekolah (5-14 tahun)',
                    'jumlah' => '786 jiwa',
                    'persentase' => '20.4%',
                    'icon' => 'ðŸŽ“',
                ],
                [
                    'kategori' => 'Usia Lanjut (>65 tahun)',
                    'jumlah' => '398 jiwa',
                    'persentase' => '10.3%',
                    'icon' => 'ðŸ‘´',
                ],
                [
                    'kategori' => 'Balita (0-4 tahun)',
                    'jumlah' => '207 jiwa',
                    'persentase' => '5.5%',
                    'icon' => 'ðŸ‘¶',
                ],
            ],
            
            'dusun' => [
                [
                    'nama' => 'Dusun Carangki Utara',
                    'kepala_dusun' => 'Arifai',
                    'deskripsi' => 'Dusun Carangki Utara merupakan sentra budidaya jamur tiram dengan hasil produksi berkualitas tinggi. Kelompok tani jamur yang terorganisir dengan baik menghasilkan jamur tiram segar yang dipasok ke pasar lokal dan regional.',
                    'potensi' => 'JAMUR TIRAM',
                    'icon' => 'ðŸ„',
                    'foto' => 'dusun-carangki-utara.jpg',
                    'foto_kepala' => 'kepala-carangki-utara.jpg',
                ],
                [
                    'nama' => 'Dusun Carangki Selatan',
                    'kepala_dusun' => 'Amiruddin',
                    'deskripsi' => 'Dusun Carangki Selatan adalah wilayah yang dikenal dengan lahan pertanian yang sangat subur. Hasil utama meliputi padi, jagung, dan berbagai jenis palawija dengan sistem irigasi teknis yang baik.',
                    'potensi' => 'PERTANIAN',
                    'icon' => 'ðŸŒ¾',
                    'foto' => 'dusun-carangki-selatan.jpg',
                    'foto_kepala' => 'kepala-carangki-selatan.jpg',
                ],
                [
                    'nama' => 'Dusun Sentosa',
                    'kepala_dusun' => 'Saharuddin',
                    'deskripsi' => 'Dusun Sentosa memiliki potensi perikanan yang berkembang pesat dengan budidaya ikan air tawar. Dilengkapi dengan kolam-kolam modern dan sistem sirkulasi air yang baik untuk hasil perikanan berkualitas.',
                    'potensi' => 'PERIKANAN',
                    'icon' => 'ðŸŸ',
                    'foto' => 'dusun-sentosa.jpg',
                    'foto_kepala' => 'kepala-sentosa.jpg',
                ],
                [
                    'nama' => 'Dusun Baku',
                    'kepala_dusun' => 'H. Ramli',
                    'deskripsi' => 'Dusun Baku merupakan wilayah dengan potensi perikanan air tawar yang sangat baik. Budidaya ikan lele, nila, dan gurame menjadi komoditas utama dengan hasil panen yang dipasok ke pasar lokal dan regional.',
                    'potensi' => 'PERIKANAN',
                    'icon' => 'ðŸŸ',
                    'foto' => 'dusun-baku.jpg',
                    'foto_kepala' => 'kepala-baku.jpg',
                ],
                [
                    'nama' => 'Dusun Cendana',
                    'kepala_dusun' => 'Zaenuddin',
                    'deskripsi' => 'Dusun Cendana adalah kawasan pertanian produktif dengan lahan yang subur. Fokus pada tanaman padi, jagung, dan palawija dengan sistem irigasi yang baik serta kelompok tani yang aktif.',
                    'potensi' => 'PERTANIAN',
                    'icon' => 'ðŸŒ¾',
                    'foto' => 'dusun-cendana.jpg',
                    'foto_kepala' => 'kepala-cendana.jpg',
                ],
                [
                    'nama' => 'Dusun Palagai',
                    'kepala_dusun' => 'Abd Azis',
                    'deskripsi' => 'Dusun Palagai memiliki potensi bambu yang melimpah dengan hutan bambu yang luas. Bambu menjadi komoditas utama untuk berbagai kerajinan dan kebutuhan konstruksi tradisional.',
                    'potensi' => 'BAMBU (BANYAK BAMBU)',
                    'icon' => 'ðŸŽ‹',
                    'foto' => 'dusun-palagai.jpg',
                    'foto_kepala' => 'kepala-palagai.jpg',
                ],
            ],
            
            'struktur_organisasi' => Cache::get('custom_struktur_organisasi', [
                'lurah' => [
                    'jabatan' => 'Lurah Borong Rappoa',
                    'nama' => '-',
                    'nip' => '-',
                ],
                'sekretaris' => [
                    'jabatan' => 'Sekretaris Lurah',
                    'nama' => 'SUPRIADI, SH',
                    'nip' => 'NIP. 198212192007011006',
                ],
                'kasi' => [
                    [
                        'jabatan' => 'Kasi Kesos dan Kepemudaan',
                        'nama' => 'ANDI NURSULAENI, S.SOS',
                        'nip' => 'NIP. 19800708 200901 2 006',
                    ],
                    [
                        'jabatan' => 'Kasi Trantib dan Pemerintah',
                        'nama' => 'MAPPINONGKO, SE',
                        'nip' => 'NIP. 19760811 200901 1 004',
                    ],
                    [
                        'jabatan' => 'Kasi Ekbang dan Pemb. Perempuan',
                        'nama' => 'SAINAL ABIDIN, S.PD',
                        'nip' => 'NIP. 19800421 200902 1 002',
                    ],
                ],
                'staf' => [
                    [
                        'nama' => 'AKHMAD, SH',
                        'nip' => 'NIP. 19870105 201503 1 002',
                    ],
                    [
                        'nama' => 'BAHRIR',
                        'nip' => 'NIP. 19700505 200901 1 000',
                    ],
                    [
                        'nama' => 'HERIANTO',
                        'nip' => 'NIP. 1972122 9200701 1 003',
                    ],
                ],
                'kepala_lingkungan' => [
                    [
                        'wilayah' => 'Lingkungan Borong Rappoa',
                        'nama' => 'YUNUS',
                    ],
                    [
                        'wilayah' => 'Lingkungan Benteng Senggang',
                        'nama' => 'SYARIFUDDIN',
                    ],
                    [
                        'wilayah' => 'Lingkungan Bonto Manai',
                        'nama' => 'MASITA',
                    ],
                    [
                        'wilayah' => 'Lingkungan Bangsalayya',
                        'nama' => 'MUKRI FAHMI, S.PD., M.PD',
                    ],
                ],
            ]),
            
            'potensi' => [
                [
                    'judul' => 'Pertanian',
                    'deskripsi' => 'Kelurahan Borong Rappoa memiliki lahan pertanian yang sangat subur. Komoditas utama meliputi padi sawah, jagung, kedelai, dan sayuran organik dengan sistem irigasi teknis yang memadai.',
                    'icon' => 'fa-wheat-awn',
                    'bg_gradient' => 'from-emerald-500 to-teal-600',
                    'text_color' => 'text-emerald-600',
                ],
                [
                    'judul' => 'Perkebunan',
                    'deskripsi' => 'Kawasan perkebunan dengan tanaman cengkeh, kopi unggulan (Kopi Na’na & Kawali), kakao, dan kelapa berkualitas yang menopang ekonomi warga.',
                    'icon' => 'fa-tree',
                    'bg_gradient' => 'from-green-500 to-emerald-600',
                    'text_color' => 'text-green-600',
                ],
                [
                    'judul' => 'Peternakan Kambing',
                    'deskripsi' => 'Usaha peternakan kambing dengan sistem kandang terawat dan didukung ketersediaan pakan hijau lokal melimpah.',
                    'icon' => 'fa-paw',
                    'bg_gradient' => 'from-amber-500 to-yellow-600',
                    'text_color' => 'text-amber-600',
                ],
                [
                    'judul' => 'UMKM & Industri',
                    'deskripsi' => 'Berkembang 72 unit UMKM di berbagai sektor: olahan kopi, olahan cengkeh, kerajinan bambu, kue tradisional, dan konveksi.',
                    'icon' => 'fa-store',
                    'bg_gradient' => 'from-blue-500 to-indigo-600',
                    'text_color' => 'text-[#1100bb]',
                ],
                [
                    'judul' => 'Pariwisata Alam',
                    'deskripsi' => 'Destinasi wisata alam perbukitan hijau, persawahan berteras, dan pemandangan lereng Gunung Battang yang sejuk dan asri.',
                    'icon' => 'fa-mountain-sun',
                    'bg_gradient' => 'from-indigo-500 to-purple-600',
                    'text_color' => 'text-indigo-600',
                ],
            ],
            
            'fasilitas' => [
                [
                    'nama' => 'Pendidikan',
                    'detail' => '5 KB/TK, 3 SD, 2 SMP, 2 SMA/SMK, 1 Madrasah',
                    'icon' => 'fa-graduation-cap',
                    'bg_gradient' => 'from-blue-500 to-indigo-600',
                ],
                [
                    'nama' => 'Kesehatan',
                    'detail' => '1 Puskesmas Pembantu, 2 Posyandu, 1 Polindes',
                    'icon' => 'fa-hospital-user',
                    'bg_gradient' => 'from-rose-500 to-red-600',
                ],
                [
                    'nama' => 'Tempat Ibadah',
                    'detail' => '8 Masjid dan 12 Musholla di lingkungan kelurahan',
                    'icon' => 'fa-mosque',
                    'bg_gradient' => 'from-emerald-500 to-teal-600',
                ],
                [
                    'nama' => 'Olahraga & Seni',
                    'detail' => '2 Lapangan Sepak Bola, 1 GOR, 1 Lapangan Voli',
                    'icon' => 'fa-futbol',
                    'bg_gradient' => 'from-indigo-500 to-blue-600',
                ],
                [
                    'nama' => 'Fasilitas Umum',
                    'detail' => 'Kantor Lurah, Balai Pertemuan, Pasar Kelurahan',
                    'icon' => 'fa-building-flag',
                    'bg_gradient' => 'from-amber-500 to-orange-600',
                ],
                [
                    'nama' => 'Infrastruktur Jalan',
                    'detail' => 'Jalan Aspal: 18 km, Jalan Paving: 12 km',
                    'icon' => 'fa-road',
                    'bg_gradient' => 'from-gray-700 to-gray-900',
                ],
            ],
            
            'berita' => [
                [
                    'judul' => 'Panen Raya Padi Serentak di Kelurahan Borong Rappoa',
                    'tanggal' => '15 Desember 2025',
                    'ringkasan' => 'Petani di Kelurahan Borong Rappoa merayakan panen raya dengan hasil mencapai 425 ton padi kualitas premium. Kepala Desa menyampaikan apresiasi dan komitmen terus mendukung kesejahteraan petani.',
                    'kategori' => 'Pertanian',
                ],
                [
                    'judul' => 'Pelatihan Digital Marketing untuk Pelaku UMKM',
                    'tanggal' => '8 Desember 2025',
                    'ringkasan' => 'Pemerintah desa mengadakan pelatihan digital marketing bagi 50 pelaku UMKM. Materi mencakup pembuatan konten, strategi penjualan online, dan manajemen media sosial.',
                    'kategori' => 'UMKM',
                ],
                [
                    'judul' => 'Festival Budaya dan Kuliner Kelurahan Borong Rappoa 2025',
                    'tanggal' => '1 Desember 2025',
                    'ringkasan' => 'Festival tahunan menampilkan pertunjukan seni tradisional, bazaar UMKM, dan lomba kuliner khas dengan pengunjung mencapai 3.000 orang dari berbagai daerah.',
                    'kategori' => 'Budaya',
                ],
            ],
            
            'galeri' => [
                [
                    'judul' => 'Persawahan Hijau',
                    'deskripsi' => 'Hamparan sawah padi yang menghijau di Dusun Carangki Utara',
                    'gambar' => 'https://images.unsplash.com/photo-1536147116438-62679a5e01f2?w=800',
                ],
                [
                    'judul' => 'Peternakan Sapi',
                    'deskripsi' => 'Peternakan sapi modern di Dusun Carangki Selatan',
                    'gambar' => 'https://images.unsplash.com/photo-1500595046743-cd271d694d30?w=800',
                ],
                [
                    'judul' => 'Wisata Alam',
                    'deskripsi' => 'Pemandangan sunset di Dusun Sentosa',
                    'gambar' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800',
                ],
                [
                    'judul' => 'Produk UMKM',
                    'deskripsi' => 'Kerajinan anyaman bambu khas Dusun Baku',
                    'gambar' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?w=800',
                ],
                [
                    'judul' => 'Perkebunan Kakao',
                    'deskripsi' => 'Tanaman kakao produktif di Dusun Cendana',
                    'gambar' => 'https://images.unsplash.com/photo-1511537190424-bbbab87ac5eb?w=800',
                ],
                [
                    'judul' => 'Budidaya Ikan',
                    'deskripsi' => 'Kolam ikan modern di Dusun Palagai',
                    'gambar' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=800',
                ],
            ],
            
            'produk_unggulan' => [
                [
                    'nama' => 'Beras Premium Borong Rappoa',
                    'deskripsi' => 'Beras kualitas super dari padi organik',
                    'harga' => 'Rp 15.000/kg',
                    'kontak' => '0821-xxxx-xxxx',
                ],
                [
                    'nama' => 'Susu Sapi Segar',
                    'deskripsi' => 'Susu sapi murni tanpa pengawet',
                    'harga' => 'Rp 10.000/liter',
                    'kontak' => '0822-xxxx-xxxx',
                ],
                [
                    'nama' => 'Keripik Pisang Aneka Rasa',
                    'deskripsi' => 'Keripik pisang renyah dengan 10 varian rasa',
                    'harga' => 'Rp 25.000/pack',
                    'kontak' => '0823-xxxx-xxxx',
                ],
                [
                    'nama' => 'Anyaman Bambu',
                    'deskripsi' => 'Kerajinan anyaman bambu untuk souvenir',
                    'harga' => 'Rp 50.000 - Rp 200.000',
                    'kontak' => '0824-xxxx-xxxx',
                ],
            ],
            
            'sosial_media' => [
                'facebook' => 'https://www.facebook.com/profile.php?id=61591490184320&mibextid=wwXIfr',
                'instagram' => 'https://www.instagram.com/desa_Borong Rappoa?igsh=MTM5Ymd1MGt0ZzMz',
                'whatsapp' => 'https://wa.me/6285211428100?text=Halo%20Admin%20Kelurahan%20Borong%20Rappoa'
            ],
        ];
            
            return $data;
        }); // End Cache::remember for data_desa_master
    }

    /**
     * Halaman Beranda (termasuk Profil, Statistik, Wilayah, Potensi)
     */
    public function beranda()
    {
        $data = $this->getDataDesa();
        
        // Cache hero sliders 5 menit (di-clear otomatis saat admin update via Cache::forget)
        $heroSliders = Cache::remember('hero_sliders_active', 300, function () {
            try {
                return HeroSlider::active()->get();
            } catch (\Exception $e) {
                return collect([]);
            }
        });
        
        $pengumuman = Cache::get('custom_pengumuman_public', [
            'judul' => 'Jam Pelayanan Kantor Kelurahan Borong Rappoa',
            'isi' => 'Pelayanan administrasi kependudukan dan surat pengantar kelurahan dibuka setiap hari Kerja (Senin - Jumat) pukul 08:00 - 16:00 WITA. Harap membawa KTP dan Kartu Keluarga.',
            'status' => 'aktif',
        ]);
        
        return view('pages.beranda', [
            'desa' => $data['desa'],
            'statistik' => $data['statistik'],
            'profil' => $data['profil'],
            'demografi' => $data['demografi'],
            'dusun' => $data['dusun'],
            'potensi' => $data['potensi'],
            'fasilitas' => $data['fasilitas'],
            'heroSliders' => $heroSliders,
            'pengumuman' => $pengumuman,
        ]);
    }



    /**
     * Halaman Berita
     */
    public function berita(Request $request)
    {
        $data = $this->getDataDesa();
        
        try {
            // Ambil berita dari database dengan pagination (9 items per page)
            // Diurutkan dari yang terbaru (created_at desc), lalu tanggal desc sebagai secondary sort
            $beritaDb = Berita::select('id', 'judul', 'kategori', 'ringkasan', 'tanggal', 'tanggal_kegiatan', 'gambar', 'created_at')
                ->orderBy('created_at', 'desc')
                ->orderBy('tanggal', 'desc')
                ->paginate(9);
        } catch (\Throwable $e) {
            $beritaDb = new LengthAwarePaginator([], 0, 9, 1);
        }
        
        return view('pages.berita', [
            'desa' => $data['desa'],
            'berita' => $beritaDb,
        ]);
    }

    /**
     * Halaman Detail Berita
     */
    public function detailBerita($id)
    {
        $data = $this->getDataDesa();
        
        try {
            $berita = Berita::findOrFail($id);
            
            // Get recent posts excluding current post
            $recentPosts = Berita::select('id', 'judul', 'kategori', 'ringkasan', 'tanggal', 'gambar', 'created_at')
                ->where('id', '!=', $id)
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();
            
            $beritaData = [
                'id' => $berita->id,
                'judul' => $berita->judul,
                'kategori' => $berita->kategori,
                'ringkasan' => $berita->ringkasan,
                'konten' => $berita->konten,
                'tanggal' => $berita->tanggal ? $berita->tanggal->format('d M Y') : '',
                'tanggal_kegiatan' => $berita->tanggal_kegiatan,
                'gambar' => $berita->gambar,
            ];
        } catch (\Throwable $e) {
            $beritaData = [
                'id' => $id,
                'judul' => 'Berita tidak tersedia',
                'kategori' => 'Informasi',
                'ringkasan' => 'Berita yang Anda buka saat ini belum tersedia.',
                'konten' => '',
                'tanggal' => '',
                'tanggal_kegiatan' => null,
                'gambar' => null,
            ];
            $recentPosts = collect([]);
        }
        
        return view('pages.detail-berita', [
            'desa' => $data['desa'],
            'berita' => $beritaData,
            'recentPosts' => $recentPosts,
        ]);
    }

    /**
     * Halaman Struktur Organisasi
     */
    public function strukturOrganisasi()
    {
        $data = $this->getDataDesa();
        return view('pages.struktur-organisasi', [
            'desa' => $data['desa'],
            'struktur_organisasi' => $data['struktur_organisasi'],
        ]);
    }

    /**
     * Halaman Kontak
     */
    public function kontak()
    {
        $data = $this->getDataDesa();
        return view('pages.kontak', [
            'desa' => $data['desa'],
            'sosial_media' => $data['sosial_media'],
        ]);
    }

    /**
     * Halaman KKN Inovasi Desa
     */
    public function kknInovasi()
    {
        $data = $this->getDataDesa();

        return view('pages.kkn-inovasi', [
            'desa' => $data['desa'],
            'profil' => $data['profil'],
        ]);
    }

    /**
     * Handle contact form submission
     */
    public function sendContact(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:5000',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'phone.required' => 'Nomor telepon wajib diisi',
            'message.required' => 'Pesan wajib diisi',
        ]);

        try {
            // Kirim email menggunakan Mail facade
            Mail::send([], [], function ($message) use ($validated) {
                $message->to('websiteBorong Rappoa115@gmail.com')
                    ->subject('Pesan Baru dari Website Kelurahan Borong Rappoa')
                    ->html("
                        <h2>Pesan Baru dari Website</h2>
                        <p><strong>Nama:</strong> {$validated['name']}</p>
                        <p><strong>Email:</strong> {$validated['email']}</p>
                        <p><strong>Telepon:</strong> {$validated['phone']}</p>
                        <p><strong>Pesan:</strong></p>
                        <p>{$validated['message']}</p>
                        <hr>
                        <p style='color: gray; font-size: 12px;'>Email ini dikirim dari form kontak website Kelurahan Borong Rappoa</p>
                    ");
            });

            return redirect()->back()->with('contact_success', 'Terima kasih! Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('contact_error', 'Maaf, terjadi kesalahan saat mengirim pesan. Silakan coba lagi nanti atau hubungi kami melalui telepon.')
                ->withInput();
        }
    }

    /**
     * Generate Sitemap XML
     * Cache 1 jam untuk mengurangi DB load saat bot crawl
     */
    public function sitemap()
    {
        $xml = Cache::remember('sitemap_xml', 3600, function () {
            try {
                // Ambil semua berita yang published
                $berita = Berita::where('status', 'published')->orderBy('tanggal_publish', 'desc')->get();
            } catch (\Exception $e) {
                $berita = collect([]);
            }

            // URL statis website
            $urls = [
                [
                    'loc' => url('/'),
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'daily',
                    'priority' => '1.0'
                ],
                [
                    'loc' => url('/berita'),
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'daily',
                    'priority' => '0.9'
                ],

                [
                    'loc' => url('/struktur-organisasi'),
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.7'
                ],
                [
                    'loc' => url('/kontak'),
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.6'
                ],
            ];

            // Tambahkan URL untuk setiap berita
            foreach ($berita as $item) {
                $urls[] = [
                    'loc' => url('/berita/' . $item->id),
                    'lastmod' => $item->updated_at->format('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.8'
                ];
            }

            // Generate XML
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            
            foreach ($urls as $url) {
                $xml .= '  <url>' . "\n";
                $xml .= '    <loc>' . htmlspecialchars($url['loc']) . '</loc>' . "\n";
                $xml .= '    <lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
                $xml .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
                $xml .= '    <priority>' . $url['priority'] . '</priority>' . "\n";
                $xml .= '  </url>' . "\n";
            }
            
            $xml .= '</urlset>';
            
            return $xml;
        }); // End Cache::remember

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Download PDF Publikasi dengan header yang benar
     */
    public function downloadPublikasi($type, $filename)
    {
        $allowedTypes = ['apb-desa', 'realisasi-apb', 'rpjmdes', 'rkpd', 'transparansi', 'program-masuk-desa', 'pembagunan'];
        
        if (!in_array($type, $allowedTypes)) {
            abort(404, 'Tipe dokumen tidak valid');
        }
        
        $path = storage_path('app/public/publikasi/' . $type . '/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }
        
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        return response()->download($path, $filename, $headers);
    }

    /**
     * View PDF Publikasi dengan header yang benar (inline display)
     */
    public function viewPublikasi($type, $filename)
    {
        $allowedTypes = ['apb-desa', 'realisasi-apb', 'rpjmdes', 'rkpd', 'transparansi', 'program-masuk-desa', 'pembagunan'];
        
        if (!in_array($type, $allowedTypes)) {
            abort(404, 'Tipe dokumen tidak valid');
        }
        
        $path = storage_path('app/public/publikasi/' . $type . '/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }
        
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ];
        
        return response()->file($path, $headers);
    }
}