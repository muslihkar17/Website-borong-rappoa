<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Berita;

use App\Models\VideoPengenalan;
use App\Models\InformasiHukum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->has('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Handle admin login with security measures
     */
    public function login(Request $request)
    {
        // Rate limiting - maksimal 5 login attempts per 15 menit per IP
        $key = 'login-attempts:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('email', $credentials['email'])->first();

        // Check if admin exists
        if (!$admin) {
            RateLimiter::hit($key, 900); // 15 minutes
            throw ValidationException::withMessages([
                'email' => 'Kredensial tidak valid.',
            ]);
        }

        // Check if account is locked
        if ($admin->isLocked()) {
            $minutesLeft = now()->diffInMinutes($admin->locked_until);
            throw ValidationException::withMessages([
                'email' => "Akun Anda terkunci. Silakan coba lagi dalam {$minutesLeft} menit.",
            ]);
        }

        // Verify password
        if (!Hash::check($credentials['password'], $admin->password)) {
            $admin->incrementLoginAttempts();
            RateLimiter::hit($key, 900);
            
            $attemptsLeft = 5 - $admin->login_attempts;
            if ($attemptsLeft > 0) {
                throw ValidationException::withMessages([
                    'email' => "Password salah. Sisa percobaan: {$attemptsLeft}",
                ]);
            } else {
                throw ValidationException::withMessages([
                    'email' => 'Akun Anda telah dikunci selama 30 menit karena terlalu banyak percobaan login yang gagal.',
                ]);
            }
        }

        // Login successful
        RateLimiter::clear($key);
        $admin->resetLoginAttempts();

        // Set session with secure flags
        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);
        $request->session()->put('admin_id', $admin->id);
        $request->session()->put('admin_email', $admin->email);
        $request->session()->put('admin_name', $admin->name);
        
        // Set session timeout to 1 hour
        config(['session.lifetime' => 60]);
        $request->session()->put('last_activity', time());

        return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! Selamat datang kembali.');
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $customStats = Cache::get('custom_kependudukan_stats', [
            'total_penduduk' => 6125,
            'total_kk' => 1853,
            'total_rt' => 14,
            'total_lingkungan' => 4,
        ]);

        $statistics = [
            'total_lingkungan' => $customStats['total_lingkungan'] ?? 4,
            'total_penduduk' => $customStats['total_penduduk'] ?? 6125,
            'total_kk' => $customStats['total_kk'] ?? 1853,
            'total_rt' => $customStats['total_rt'] ?? 14,
            'total_berita' => 0,
        ];
        
        // Ambil data dari database dengan try-catch
        try {
            $statistics['total_berita'] = Berita::count();
        } catch (\Exception $e) {
            // Jika database error, gunakan nilai default (0)
        }
        
        // Data admin dari session
        $admin = [
            'name' => session('admin_name', 'Administrator'),
            'email' => session('admin_email', 'admin@borongrappoa.com'),
        ];
        
        $defaultStruktur = [
            'lurah' => ['nama' => '-', 'nip' => '-'],
            'sekretaris' => ['nama' => 'SUPRIADI, SH', 'nip' => 'NIP. 198212192007011006'],
            'kasi' => [
                ['jabatan' => 'Kasi Kesos dan Kepemudaan', 'nama' => 'ANDI NURSULAENI, S.SOS', 'nip' => 'NIP. 19800708 200901 2 006'],
                ['jabatan' => 'Kasi Trantib dan Pemerintah', 'nama' => 'MAPPINONGKO, SE', 'nip' => 'NIP. 19760811 200901 1 004'],
                ['jabatan' => 'Kasi Ekbang dan Pemb. Perempuan', 'nama' => 'SAINAL ABIDIN, S.PD', 'nip' => 'NIP. 19800421 200902 1 002'],
            ],
            'staf' => [
                ['nama' => 'AKHMAD, SH', 'nip' => 'NIP. 19870105 201503 1 002'],
                ['nama' => 'BAHRIR', 'nip' => 'NIP. 19700505 200901 1 000'],
                ['nama' => 'HERIANTO', 'nip' => 'NIP. 1972122 9200701 1 003'],
            ],
            'kepala_lingkungan' => [
                ['wilayah' => 'Lingkungan Borong Rappoa', 'nama' => 'YUNUS'],
                ['wilayah' => 'Lingkungan Benteng Senggang', 'nama' => 'SYARIFUDDIN'],
                ['wilayah' => 'Lingkungan Bonto Manai', 'nama' => 'MASITA'],
                ['wilayah' => 'Lingkungan Bangsalayya', 'nama' => 'MUKRI FAHMI, S.PD., M.PD'],
            ],
        ];

        $struktur = Cache::get('custom_struktur_organisasi', $defaultStruktur);

        return view('admin.dashboard', [
            'admin' => $admin,
            'statistics' => $statistics,
            'struktur' => $struktur,
        ]);
    }

    /**
     * Update data kependudukan & statistik kelurahan
     */
    public function updateKependudukan(Request $request)
    {
        $validated = $request->validate([
            'total_penduduk' => 'required|numeric|min:0',
            'total_kk' => 'required|numeric|min:0',
            'total_rt' => 'required|numeric|min:0',
            'total_lingkungan' => 'required|numeric|min:0',
        ]);

        Cache::forever('custom_kependudukan_stats', $validated);
        Cache::forget('data_desa_master');

        return redirect()->route('admin.dashboard')->with('success', 'Data kependudukan & statistik kelurahan berhasil diperbarui!');
    }

    /**
     * Update Struktur Organisasi Kelurahan
     */
    public function updateStrukturOrganisasi(Request $request)
    {
        $validated = $request->validate([
            'lurah_nama' => 'required|string|max:255',
            'lurah_nip' => 'required|string|max:255',
            'sekretaris_nama' => 'required|string|max:255',
            'sekretaris_nip' => 'required|string|max:255',
            'kasi_nama_1' => 'required|string|max:255',
            'kasi_nip_1' => 'required|string|max:255',
            'kasi_nama_2' => 'required|string|max:255',
            'kasi_nip_2' => 'required|string|max:255',
            'kasi_nama_3' => 'required|string|max:255',
            'kasi_nip_3' => 'required|string|max:255',
            'staf_nama_1' => 'required|string|max:255',
            'staf_nip_1' => 'required|string|max:255',
            'staf_nama_2' => 'required|string|max:255',
            'staf_nip_2' => 'required|string|max:255',
            'staf_nama_3' => 'required|string|max:255',
            'staf_nip_3' => 'required|string|max:255',
            'lingkungan_nama_1' => 'required|string|max:255',
            'lingkungan_nama_2' => 'required|string|max:255',
            'lingkungan_nama_3' => 'required|string|max:255',
            'lingkungan_nama_4' => 'required|string|max:255',
        ]);

        $strukturData = [
            'lurah' => [
                'jabatan' => 'Lurah Borong Rappoa',
                'nama' => $validated['lurah_nama'],
                'nip' => $validated['lurah_nip'],
            ],
            'sekretaris' => [
                'jabatan' => 'Sekretaris Lurah',
                'nama' => $validated['sekretaris_nama'],
                'nip' => $validated['sekretaris_nip'],
            ],
            'kasi' => [
                [
                    'jabatan' => 'Kasi Kesos dan Kepemudaan',
                    'nama' => $validated['kasi_nama_1'],
                    'nip' => $validated['kasi_nip_1'],
                ],
                [
                    'jabatan' => 'Kasi Trantib dan Pemerintah',
                    'nama' => $validated['kasi_nama_2'],
                    'nip' => $validated['kasi_nip_2'],
                ],
                [
                    'jabatan' => 'Kasi Ekbang dan Pemb. Perempuan',
                    'nama' => $validated['kasi_nama_3'],
                    'nip' => $validated['kasi_nip_3'],
                ],
            ],
            'staf' => [
                [
                    'nama' => $validated['staf_nama_1'],
                    'nip' => $validated['staf_nip_1'],
                ],
                [
                    'nama' => $validated['staf_nama_2'],
                    'nip' => $validated['staf_nip_2'],
                ],
                [
                    'nama' => $validated['staf_nama_3'],
                    'nip' => $validated['staf_nip_3'],
                ],
            ],
            'kepala_lingkungan' => [
                [
                    'wilayah' => 'Lingkungan Borong Rappoa',
                    'nama' => $validated['lingkungan_nama_1'],
                ],
                [
                    'wilayah' => 'Lingkungan Benteng Senggang',
                    'nama' => $validated['lingkungan_nama_2'],
                ],
                [
                    'wilayah' => 'Lingkungan Bonto Manai',
                    'nama' => $validated['lingkungan_nama_3'],
                ],
                [
                    'wilayah' => 'Lingkungan Bangsalayya',
                    'nama' => $validated['lingkungan_nama_4'],
                ],
            ],
        ];

        Cache::forever('custom_struktur_organisasi', $strukturData);
        Cache::forget('data_desa_master');

        return redirect()->route('admin.dashboard')->with('success', 'Struktur organisasi kelurahan berhasil diperbarui!');
    }

    /**
     * Logout admin
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda telah logout dari mode admin.');
    }

    /*
    |--------------------------------------------------------------------------
    | Berita CRUD Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Compress dan resize gambar untuk optimasi Open Graph (WhatsApp, Facebook, dll)
     * 
     * @param string $sourcePath Path file sumber
     * @param string $destPath Path file tujuan
     * @param int $maxWidth Lebar maksimal (default 1200px untuk OG optimal)
     * @param int $quality Kualitas JPEG (0-100, default 85)
     * @return bool True jika berhasil, false jika gagal
     */
    private function compressAndResizeImage($sourcePath, $destPath, $maxWidth = 1200, $quality = 85)
    {
        try {
            // Dapatkan info gambar asli
            $imageInfo = @getimagesize($sourcePath);
            if ($imageInfo === false) {
                return false;
            }
            
            $width = $imageInfo[0];
            $height = $imageInfo[1];
            $mime = $imageInfo['mime'];
            
            // Buat image resource dari file sumber
            switch ($mime) {
                case 'image/jpeg':
                case 'image/jpg':
                    $sourceImage = @imagecreatefromjpeg($sourcePath);
                    break;
                case 'image/png':
                    $sourceImage = @imagecreatefrompng($sourcePath);
                    break;
                case 'image/gif':
                    $sourceImage = @imagecreatefromgif($sourcePath);
                    break;
                case 'image/webp':
                    $sourceImage = @imagecreatefromwebp($sourcePath);
                    break;
                default:
                    return false;
            }
            
            if (!$sourceImage) {
                return false;
            }
            
            // Hitung dimensi baru (pertahankan aspect ratio)
            $newWidth = $width;
            $newHeight = $height;
            
            if ($width > $maxWidth) {
                $ratio = $maxWidth / $width;
                $newWidth = $maxWidth;
                $newHeight = (int)($height * $ratio);
            }
            
            // Buat canvas baru dengan ukuran yang di-resize
            $newImage = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency for PNG
            if ($mime === 'image/png') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefill($newImage, 0, 0, $transparent);
            } else {
                // Fill with white background for JPEG
                $white = imagecolorallocate($newImage, 255, 255, 255);
                imagefill($newImage, 0, 0, $white);
            }
            
            // Resize dengan kualitas tinggi
            imagecopyresampled(
                $newImage, $sourceImage,
                0, 0, 0, 0,
                $newWidth, $newHeight, $width, $height
            );
            
            // Simpan sebagai JPEG dengan kompresi
            $result = imagejpeg($newImage, $destPath, $quality);
            
            // Bersihkan memory
            imagedestroy($sourceImage);
            imagedestroy($newImage);
            
            return $result;
            
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get desa data helper
     */
    private function getDesaData()
    {
        $desaController = new DesaController();
        $data = $desaController->getDataDesa();
        return $data['desa'];
    }

    /**
     * Show list of berita
     */
    public function indexBerita()
    {
        $beritaList = Berita::orderBy('tanggal', 'desc')->paginate(10);
        return view('admin.berita.index', compact('beritaList'));
    }

    /**
     * Show create berita form
     */
    public function createBerita()
    {
        return view('admin.berita.create', [
            'desa' => $this->getDesaData(),
        ]);
    }

    /**
     * Store new berita
     */
    public function storeBerita(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-\_\.,!?\(\)]+$/u',
            'kategori' => 'required|string|max:100',
            'tanggal_kegiatan' => 'nullable|date',
            'ringkasan' => 'required|string|max:500',
            'konten' => 'required|string|max:50000',
            'gambar' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120|dimensions:min_width=200,min_height=200,max_width=4096,max_height=4096',
        ], [
            'judul.regex' => 'Judul hanya boleh mengandung huruf, angka, dan karakter standar.',
            'kategori.required' => 'Kategori wajib diisi.',
            'tanggal_kegiatan.date' => 'Format tanggal tidak valid.',
            'gambar.dimensions' => 'Dimensi gambar harus antara 200x200 hingga 4096x4096 pixel.',
            'gambar.max' => 'Ukuran gambar maksimal 5MB.',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            
            // Validasi tambahan - cek apakah file benar-benar gambar
            $imageInfo = @getimagesize($gambar->getPathname());
            if ($imageInfo === false) {
                return back()->withErrors(['gambar' => 'File yang diupload bukan gambar yang valid.'])->withInput();
            }
            
            // Sanitize filename untuk mencegah directory traversal
            $originalName = $gambar->getClientOriginalName();
            $sanitizedName = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($originalName));
            $gambarName = time() . '_' . substr($sanitizedName, 0, 100);
            
            // Force extension to jpg for compressed output
            $gambarName = pathinfo($gambarName, PATHINFO_FILENAME) . '.jpg';
            
            // Pastikan direktori exists
            $uploadPath = public_path('storage/berita');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Compress dan resize gambar untuk optimasi Open Graph
            $gambarPath = $this->compressAndResizeImage($gambar->getPathname(), $uploadPath . '/' . $gambarName, 1200, 85);
            if ($gambarPath) {
                $gambarPath = $gambarName;
            } else {
                // Fallback: simpan tanpa compress jika gagal
                $gambar->move($uploadPath, $gambarName);
                $gambarPath = $gambarName;
            }
        }

        Berita::create([
            'judul' => strip_tags($request->judul),
            'kategori' => $request->kategori,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'ringkasan' => strip_tags($request->ringkasan),
            'konten' => $request->konten, // Konten bisa contain HTML dari editor
            'tanggal' => now(),
            'gambar' => $gambarPath,
        ]);

        // Clear cache berita
        Cache::forget('berita_list');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    /**
     * Show edit berita form
     */
    public function editBerita($id)
    {
        $berita = Berita::findOrFail($id);

        return view('admin.berita.edit', [
            'berita' => [
                'judul' => $berita->judul,
                'kategori' => $berita->kategori,
                'tanggal_kegiatan' => $berita->tanggal_kegiatan,
                'ringkasan' => $berita->ringkasan,
                'konten' => $berita->konten,
                'gambar' => $berita->gambar,
            ],
            'id' => $id,
            'desa' => $this->getDesaData(),
        ]);
    }

    /**
     * Update berita
     */
    public function updateBerita(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-\_\.,!?\(\)]+$/u',
            'kategori' => 'required|string|max:100',
            'tanggal_kegiatan' => 'nullable|date',
            'ringkasan' => 'required|string|max:500',
            'konten' => 'required|string|max:50000',
            'gambar' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120|dimensions:min_width=200,min_height=200,max_width=4096,max_height=4096',
        ], [
            'judul.regex' => 'Judul hanya boleh mengandung huruf, angka, dan karakter standar.',
            'kategori.required' => 'Kategori wajib diisi.',
            'tanggal_kegiatan.date' => 'Format tanggal tidak valid.',
            'gambar.dimensions' => 'Dimensi gambar harus antara 200x200 hingga 4096x4096 pixel.',
            'gambar.max' => 'Ukuran gambar maksimal 5MB.',
        ]);

        $berita = Berita::findOrFail($id);
        
        $gambarPath = $berita->gambar;
        if ($request->hasFile('gambar')) {
            // Validasi tambahan - cek apakah file benar-benar gambar
            $gambar = $request->file('gambar');
            $imageInfo = @getimagesize($gambar->getPathname());
            if ($imageInfo === false) {
                return back()->withErrors(['gambar' => 'File yang diupload bukan gambar yang valid.'])->withInput();
            }
            
            // Hapus gambar lama jika ada
            if ($berita->gambar && file_exists(public_path('storage/berita/' . $berita->gambar))) {
                @unlink(public_path('storage/berita/' . $berita->gambar));
            }
            
            // Sanitize filename
            $originalName = $gambar->getClientOriginalName();
            $sanitizedName = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($originalName));
            $gambarName = time() . '_' . substr($sanitizedName, 0, 100);
            
            // Force extension to jpg for compressed output
            $gambarName = pathinfo($gambarName, PATHINFO_FILENAME) . '.jpg';
            
            // Pastikan direktori exists
            $uploadPath = public_path('storage/berita');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Compress dan resize gambar untuk optimasi Open Graph
            $compressed = $this->compressAndResizeImage($gambar->getPathname(), $uploadPath . '/' . $gambarName, 1200, 85);
            if ($compressed) {
                $gambarPath = $gambarName;
            } else {
                // Fallback: simpan tanpa compress jika gagal
                try {
                    $gambar->move($uploadPath, $gambarName);
                    $gambarPath = $gambarName;
                } catch (\Exception $e) {
                    $gambarPath = $berita->gambar;
                }
            }
        }

        $berita->update([
            'judul' => strip_tags($request->judul),
            'kategori' => $request->kategori,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'ringkasan' => strip_tags($request->ringkasan),
            'konten' => $request->konten,
            'gambar' => $gambarPath,
        ]);

        // Clear cache berita
        Cache::forget('berita_list');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diupdate!');
    }

    /**
     * Delete berita
     */
    public function deleteBerita($id)
    {
        $berita = Berita::findOrFail($id);
        
        // Hapus gambar jika ada
        if ($berita->gambar && file_exists(public_path('storage/berita/' . $berita->gambar))) {
            unlink(public_path('storage/berita/' . $berita->gambar));
        }
        
        $berita->delete();

        // Clear cache berita
        Cache::forget('berita_list');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }



    /*
    |--------------------------------------------------------------------------
    | Video Pengenalan CRUD
    |--------------------------------------------------------------------------
    */

    /**
     * Show list of video
     */
    public function indexVideo()
    {
        $videoList = VideoPengenalan::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.video.index', compact('videoList'));
    }

    /**
     * Show create video form
     */
    public function createVideo()
    {
        return view('admin.video.create', [
            'desa' => $this->getDesaData(),
        ]);
    }

    /**
     * Store new video
     */
    public function storeVideo(Request $request)
    {
        try {
            // Log input untuk debugging
            \Log::info('Video Store Input:', $request->all());
            
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string|max:5000',
                'youtube_url' => 'required|string',
                'urutan' => 'nullable|integer|min:0',
            ], [
                'judul.required' => 'Judul video harus diisi',
                'deskripsi.required' => 'Deskripsi harus diisi',
                'youtube_url.required' => 'URL YouTube harus diisi',
            ]);

            // Extract YouTube ID from URL
            $youtubeId = VideoPengenalan::extractYoutubeId($request->youtube_url);
            
            if (!$youtubeId) {
                \Log::warning('Video Store Error: Invalid YouTube URL', ['url' => $request->youtube_url]);
                return back()->withErrors(['youtube_url' => 'URL YouTube tidak valid. Format yang didukung: youtube.com/watch?v=xxx atau youtu.be/xxx'])->withInput();
            }

            // Create video
            $video = VideoPengenalan::create([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'youtube_url' => $request->youtube_url,
                'youtube_id' => $youtubeId,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'urutan' => $request->urutan ?? 0,
            ]);

            \Log::info('Video Created Successfully:', ['id' => $video->id, 'judul' => $video->judul]);

            // Clear cache video agar realtime
            Cache::forget('video_pengenalan');

            return redirect()->route('admin.video.index')->with('success', 'Video berhasil ditambahkan!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Video Store Validation Error:', ['errors' => $e->errors()]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Video Store Error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Show edit video form
     */
    public function editVideo($id)
    {
        $video = VideoPengenalan::findOrFail($id);

        return view('admin.video.edit', [
            'video' => $video,
            'id' => $id,
            'desa' => $this->getDesaData(),
        ]);
    }

    /**
     * Update video
     */
    public function updateVideo(Request $request, $id)
    {
        try {
            \Log::info('Video Update Input:', array_merge(['id' => $id], $request->all()));
            
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string|max:5000',
                'youtube_url' => 'required|string',
                'urutan' => 'nullable|integer|min:0',
            ], [
                'judul.required' => 'Judul video harus diisi',
                'deskripsi.required' => 'Deskripsi harus diisi',
                'youtube_url.required' => 'URL YouTube harus diisi',
            ]);

            $video = VideoPengenalan::findOrFail($id);
            
            // Extract YouTube ID from URL
            $youtubeId = VideoPengenalan::extractYoutubeId($request->youtube_url);
            
            if (!$youtubeId) {
                \Log::warning('Video Update Error: Invalid YouTube URL', ['url' => $request->youtube_url]);
                return back()->withErrors(['youtube_url' => 'URL YouTube tidak valid. Format yang didukung: youtube.com/watch?v=xxx atau youtu.be/xxx'])->withInput();
            }

            $video->update([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'youtube_url' => $request->youtube_url,
                'youtube_id' => $youtubeId,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'urutan' => $request->urutan ?? 0,
            ]);

            \Log::info('Video Updated Successfully:', ['id' => $video->id, 'judul' => $video->judul]);

            // Clear cache video agar realtime
            Cache::forget('video_pengenalan');

            return redirect()->route('admin.video.index')->with('success', 'Video berhasil diupdate!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Video Update Validation Error:', ['errors' => $e->errors()]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Video Update Error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Delete video
     */
    public function deleteVideo($id)
    {
        $video = VideoPengenalan::findOrFail($id);
        $video->delete();

        // Clear cache video agar realtime
        Cache::forget('video_pengenalan');

        return redirect()->route('admin.video.index')->with('success', 'Video berhasil dihapus!');
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI HUKUM MANAGEMENT
    |--------------------------------------------------------------------------
    */

    /**
     * Show create informasi hukum form
     */
    public function createInformasiHukum()
    {
        try {
            $informasiHukum = InformasiHukum::orderBy('tanggal_ditetapkan', 'desc')->get();
        } catch (\Exception $e) {
            $informasiHukum = collect();
        }
        
        // Get desa data for footer
        $desa = [
            'alamat' => 'Jl. Poros Maros-Bone, Kecamatan Tanralili, Kabupaten Maros, Sulawesi Selatan',
            'telepon' => '0411-2871234',
            'email' => 'websiteBorong Rappoa115@gmail.com',
            'website' => 'https://www.desaBorong Rappoamaros.com/',
        ];
        
        return view('admin.informasi-hukum-create', compact('informasiHukum', 'desa'));
    }

    /**
     * Store new informasi hukum
     */
    public function storeInformasiHukum(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:peraturan_desa,keputusan_kepala_desa,dokumen_resmi',
            'nomor_dokumen' => 'nullable|string|max:100',
            'tanggal_ditetapkan' => 'nullable|date',
            'ringkasan' => 'required|string',
            'file_dokumen' => 'nullable|file|mimes:pdf|max:5120', // Max 5MB
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        // Handle file upload
        if ($request->hasFile('file_dokumen')) {
            $file = $request->file('file_dokumen');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/dokumen-hukum'), $filename);
            $validated['file_dokumen'] = 'storage/dokumen-hukum/' . $filename;
        }

        InformasiHukum::create($validated);

        // Clear cache informasi hukum agar realtime
        Cache::forget('informasi_hukum_list');

        return redirect()->route('informasi-hukum')->with('success', 'Informasi hukum berhasil ditambahkan!');
    }

    /**
     * Show edit informasi hukum form
     */
    public function editInformasiHukum($id)
    {
        $informasiHukum = InformasiHukum::findOrFail($id);
        try {
            $allInformasiHukum = InformasiHukum::orderBy('tanggal_ditetapkan', 'desc')->get();
        } catch (\Exception $e) {
            $allInformasiHukum = collect();
        }
        
        // Get desa data for footer
        $desa = [
            'alamat' => 'Jl. Poros Maros-Bone, Kecamatan Tanralili, Kabupaten Maros, Sulawesi Selatan',
            'telepon' => '0411-2871234',
            'email' => 'websiteBorong Rappoa115@gmail.com',
            'website' => 'https://www.desaBorong Rappoamaros.com/',
        ];
        
        return view('admin.informasi-hukum-edit', compact('informasiHukum', 'allInformasiHukum', 'desa'));
    }

    /**
     * Update informasi hukum
     */
    public function updateInformasiHukum(Request $request, $id)
    {
        $informasiHukum = InformasiHukum::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:peraturan_desa,keputusan_kepala_desa,dokumen_resmi',
            'nomor_dokumen' => 'nullable|string|max:100',
            'tanggal_ditetapkan' => 'nullable|date',
            'ringkasan' => 'required|string',
            'file_dokumen' => 'nullable|file|mimes:pdf|max:5120',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        // Handle file upload
        if ($request->hasFile('file_dokumen')) {
            // Delete old file if exists
            if ($informasiHukum->file_dokumen && file_exists(public_path($informasiHukum->file_dokumen))) {
                unlink(public_path($informasiHukum->file_dokumen));
            }

            $file = $request->file('file_dokumen');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/dokumen-hukum'), $filename);
            $validated['file_dokumen'] = 'storage/dokumen-hukum/' . $filename;
        }

        $informasiHukum->update($validated);

        // Clear cache informasi hukum agar realtime
        Cache::forget('informasi_hukum_list');

        return redirect()->route('informasi-hukum')->with('success', 'Informasi hukum berhasil diperbarui!');
    }

    /**
     * Delete informasi hukum
     */
    public function deleteInformasiHukum($id)
    {
        \Log::info('Delete request received', ['id' => $id, 'method' => request()->method(), 'url' => request()->fullUrl()]);
        
        $informasiHukum = InformasiHukum::findOrFail($id);

        // Delete file if exists
        if ($informasiHukum->file_dokumen && file_exists(public_path($informasiHukum->file_dokumen))) {
            unlink(public_path($informasiHukum->file_dokumen));
        }

        $informasiHukum->delete();

        // Clear cache informasi hukum agar realtime
        Cache::forget('informasi_hukum_list');

        return redirect()->route('informasi-hukum')->with('success', 'Informasi hukum berhasil dihapus!');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper: Convert Image to WebP
    |--------------------------------------------------------------------------
    */

    /**
     * Convert uploaded image to WebP format using GD library
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder Subfolder inside public/storage/
     * @param int $quality WebP quality (0-100)
     * @return string Relative path to the saved WebP file
     */
    private function convertToWebp($file, $folder, $quality = 80)
    {
        $destinationPath = public_path('storage/' . $folder);

        // Buat direktori jika belum ada
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $filename = time() . '_' . uniqid() . '.webp';
        $outputPath = $destinationPath . '/' . $filename;

        // Baca gambar berdasarkan tipe MIME
        $mime = $file->getMimeType();
        $sourceImage = null;

        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $sourceImage = @imagecreatefromjpeg($file->getRealPath());
                break;
            case 'image/png':
                $sourceImage = @imagecreatefrompng($file->getRealPath());
                // Preserve transparency
                if ($sourceImage) {
                    imagepalettetotruecolor($sourceImage);
                    imagealphablending($sourceImage, true);
                    imagesavealpha($sourceImage, true);
                }
                break;
            case 'image/gif':
                $sourceImage = @imagecreatefromgif($file->getRealPath());
                break;
            case 'image/bmp':
            case 'image/x-ms-bmp':
                $sourceImage = @imagecreatefrombmp($file->getRealPath());
                break;
            case 'image/webp':
                // Sudah WebP, langsung simpan
                $file->move($destinationPath, $filename);
                return 'storage/' . $folder . '/' . $filename;
            default:
                // Format tidak didukung untuk konversi, simpan apa adanya
                $fallbackName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationPath, $fallbackName);
                \Log::warning('WebP conversion: Unsupported MIME type ' . $mime . ', saved as original format');
                return 'storage/' . $folder . '/' . $fallbackName;
        }

        if (!$sourceImage) {
            // Gagal membaca image, simpan file asli
            $fallbackName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fallbackName);
            \Log::warning('WebP conversion: Failed to create image resource, saved as original');
            return 'storage/' . $folder . '/' . $fallbackName;
        }

        // Konversi ke WebP
        $success = imagewebp($sourceImage, $outputPath, $quality);
        imagedestroy($sourceImage);

        if (!$success) {
            // Gagal konversi, simpan file asli
            $fallbackName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fallbackName);
            \Log::warning('WebP conversion: imagewebp() failed, saved as original');
            return 'storage/' . $folder . '/' . $fallbackName;
        }

        \Log::info('WebP conversion: Successfully converted ' . $file->getClientOriginalName() . ' to ' . $filename);
        return 'storage/' . $folder . '/' . $filename;
    }
}
