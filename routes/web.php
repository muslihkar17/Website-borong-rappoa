<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HeroSliderController;
use App\Http\Controllers\PublikasiController;
use App\Http\Controllers\DataDesaController;

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected Area)
|--------------------------------------------------------------------------
*/

// Admin Login (URL tersembunyi untuk keamanan) - dengan rate limiting ketat
Route::middleware(['throttle:20,5'])->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
});

// Admin Logout
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Download PDF Publikasi (Public - tanpa login)
Route::get('/publikasi/download/{type}/{id}', [PublikasiController::class, 'downloadPDF'])->name('publikasi.download');

// Download PDF Data Desa (Public - tanpa login)
Route::get('/data-desa/download/{type}/{id}', [DataDesaController::class, 'downloadPDF'])->name('data-desa.download');

// Admin CRUD Routes (Protected by middleware) - dengan rate limiting
Route::middleware(['admin.auth', 'throttle:60,1'])->group(function () {
    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/update-kependudukan', [AdminController::class, 'updateKependudukan'])->name('admin.update-kependudukan');
    Route::post('/admin/update-struktur', [AdminController::class, 'updateStrukturOrganisasi'])->name('admin.update-struktur');
    
    // Hero Slider CRUD
    Route::get('/admin/hero-slider', [HeroSliderController::class, 'index'])->name('admin.hero-slider');
    Route::post('/admin/hero-slider/store', [HeroSliderController::class, 'store'])->name('admin.hero-slider.store');
    Route::delete('/admin/hero-slider/{id}', [HeroSliderController::class, 'destroy'])->name('admin.hero-slider.destroy');
    Route::patch('/admin/hero-slider/{id}/toggle', [HeroSliderController::class, 'toggleActive'])->name('admin.hero-slider.toggle');
    
    // Berita CRUD
    Route::get('/admin/berita', [AdminController::class, 'indexBerita'])->name('admin.berita.index');
    Route::get('/admin/berita/create', [AdminController::class, 'createBerita'])->name('admin.berita.create');
    Route::post('/admin/berita/store', [AdminController::class, 'storeBerita'])->name('admin.berita.store');
    Route::get('/admin/berita/{id}/edit', [AdminController::class, 'editBerita'])->name('admin.berita.edit');
    Route::put('/admin/berita/{id}/update', [AdminController::class, 'updateBerita'])->name('admin.berita.update');
    Route::delete('/admin/berita/{id}/delete', [AdminController::class, 'deleteBerita'])->name('admin.berita.delete');
    

    
    // Video Pengenalan CRUD
    Route::get('/admin/video', [AdminController::class, 'indexVideo'])->name('admin.video.index');
    Route::get('/admin/video/create', [AdminController::class, 'createVideo'])->name('admin.video.create');
    Route::post('/admin/video/store', [AdminController::class, 'storeVideo'])->name('admin.video.store');
    Route::get('/admin/video/{id}/edit', [AdminController::class, 'editVideo'])->name('admin.video.edit');
    Route::put('/admin/video/{id}/update', [AdminController::class, 'updateVideo'])->name('admin.video.update');
    Route::delete('/admin/video/{id}/delete', [AdminController::class, 'deleteVideo'])->name('admin.video.delete');
    
    // Informasi Hukum CRUD
    Route::get('/admin/informasi-hukum/create', [AdminController::class, 'createInformasiHukum'])->name('admin.informasi-hukum.create');
    Route::post('/admin/informasi-hukum/store', [AdminController::class, 'storeInformasiHukum'])->name('admin.informasi-hukum.store');
    Route::get('/admin/informasi-hukum/{id}/edit', [AdminController::class, 'editInformasiHukum'])->name('admin.informasi-hukum.edit');
    Route::post('/admin/informasi-hukum/{id}', [AdminController::class, 'updateInformasiHukum'])->name('admin.informasi-hukum.update');
    Route::get('/admin/informasi-hukum/{id}/delete', [AdminController::class, 'deleteInformasiHukum'])->name('admin.informasi-hukum.delete');
    
    // ========== PUBLIKASI CRUD ==========
    Route::get('/admin/publikasi', [PublikasiController::class, 'index'])->name('admin.publikasi');
    
    // APB Desa CRUD
    Route::get('/admin/publikasi/apb-desa', [PublikasiController::class, 'apbDesaIndex'])->name('admin.publikasi.apb-desa');
    Route::get('/admin/publikasi/apb-desa/create', [PublikasiController::class, 'apbDesaCreate'])->name('admin.publikasi.apb-desa.create');
    Route::post('/admin/publikasi/apb-desa/store', [PublikasiController::class, 'apbDesaStore'])->name('admin.publikasi.apb-desa.store');
    Route::get('/admin/publikasi/apb-desa/{id}/edit', [PublikasiController::class, 'apbDesaEdit'])->name('admin.publikasi.apb-desa.edit');
    Route::put('/admin/publikasi/apb-desa/{id}/update', [PublikasiController::class, 'apbDesaUpdate'])->name('admin.publikasi.apb-desa.update');
    Route::delete('/admin/publikasi/apb-desa/{id}/delete', [PublikasiController::class, 'apbDesaDelete'])->name('admin.publikasi.apb-desa.delete');
    
    // Realisasi APB CRUD
    Route::get('/admin/publikasi/realisasi-apb', [PublikasiController::class, 'realisasiApbIndex'])->name('admin.publikasi.realisasi-apb');
    Route::get('/admin/publikasi/realisasi-apb/create', [PublikasiController::class, 'realisasiApbCreate'])->name('admin.publikasi.realisasi-apb.create');
    Route::post('/admin/publikasi/realisasi-apb/store', [PublikasiController::class, 'realisasiApbStore'])->name('admin.publikasi.realisasi-apb.store');
    Route::get('/admin/publikasi/realisasi-apb/{id}/edit', [PublikasiController::class, 'realisasiApbEdit'])->name('admin.publikasi.realisasi-apb.edit');
    Route::put('/admin/publikasi/realisasi-apb/{id}/update', [PublikasiController::class, 'realisasiApbUpdate'])->name('admin.publikasi.realisasi-apb.update');
    Route::delete('/admin/publikasi/realisasi-apb/{id}/delete', [PublikasiController::class, 'realisasiApbDelete'])->name('admin.publikasi.realisasi-apb.delete');
    
    // RPJMDES CRUD
    Route::get('/admin/publikasi/rpjmdes', [PublikasiController::class, 'rpjmdesIndex'])->name('admin.publikasi.rpjmdes');
    Route::get('/admin/publikasi/rpjmdes/create', [PublikasiController::class, 'rpjmdesCreate'])->name('admin.publikasi.rpjmdes.create');
    Route::post('/admin/publikasi/rpjmdes/store', [PublikasiController::class, 'rpjmdesStore'])->name('admin.publikasi.rpjmdes.store');
    Route::get('/admin/publikasi/rpjmdes/{id}/edit', [PublikasiController::class, 'rpjmdesEdit'])->name('admin.publikasi.rpjmdes.edit');
    Route::put('/admin/publikasi/rpjmdes/{id}/update', [PublikasiController::class, 'rpjmdesUpdate'])->name('admin.publikasi.rpjmdes.update');
    Route::delete('/admin/publikasi/rpjmdes/{id}/delete', [PublikasiController::class, 'rpjmdesDelete'])->name('admin.publikasi.rpjmdes.delete');
    
    // RKPD CRUD
    Route::get('/admin/publikasi/rkpd', [PublikasiController::class, 'rkpdIndex'])->name('admin.publikasi.rkpd');
    Route::get('/admin/publikasi/rkpd/create', [PublikasiController::class, 'rkpdCreate'])->name('admin.publikasi.rkpd.create');
    Route::post('/admin/publikasi/rkpd/store', [PublikasiController::class, 'rkpdStore'])->name('admin.publikasi.rkpd.store');
    Route::get('/admin/publikasi/rkpd/{id}/edit', [PublikasiController::class, 'rkpdEdit'])->name('admin.publikasi.rkpd.edit');
    Route::put('/admin/publikasi/rkpd/{id}/update', [PublikasiController::class, 'rkpdUpdate'])->name('admin.publikasi.rkpd.update');
    Route::delete('/admin/publikasi/rkpd/{id}/delete', [PublikasiController::class, 'rkpdDelete'])->name('admin.publikasi.rkpd.delete');
    
    // Transparansi CRUD
    Route::get('/admin/publikasi/transparansi', [PublikasiController::class, 'transparansiIndex'])->name('admin.publikasi.transparansi');
    Route::get('/admin/publikasi/transparansi/create', [PublikasiController::class, 'transparansiCreate'])->name('admin.publikasi.transparansi.create');
    Route::post('/admin/publikasi/transparansi/store', [PublikasiController::class, 'transparansiStore'])->name('admin.publikasi.transparansi.store');
    Route::get('/admin/publikasi/transparansi/{id}/edit', [PublikasiController::class, 'transparansiEdit'])->name('admin.publikasi.transparansi.edit');
    Route::put('/admin/publikasi/transparansi/{id}/update', [PublikasiController::class, 'transparansiUpdate'])->name('admin.publikasi.transparansi.update');
    Route::delete('/admin/publikasi/transparansi/{id}/delete', [PublikasiController::class, 'transparansiDelete'])->name('admin.publikasi.transparansi.delete');
    
    // Program Masuk Desa CRUD
    Route::get('/admin/publikasi/program-masuk-desa', [PublikasiController::class, 'programMasukDesaIndex'])->name('admin.publikasi.program-masuk-desa');
    Route::get('/admin/publikasi/program-masuk-desa/create', [PublikasiController::class, 'programMasukDesaCreate'])->name('admin.publikasi.program-masuk-desa.create');
    Route::post('/admin/publikasi/program-masuk-desa/store', [PublikasiController::class, 'programMasukDesaStore'])->name('admin.publikasi.program-masuk-desa.store');
    Route::get('/admin/publikasi/program-masuk-desa/{id}/edit', [PublikasiController::class, 'programMasukDesaEdit'])->name('admin.publikasi.program-masuk-desa.edit');
    Route::put('/admin/publikasi/program-masuk-desa/{id}/update', [PublikasiController::class, 'programMasukDesaUpdate'])->name('admin.publikasi.program-masuk-desa.update');
    Route::delete('/admin/publikasi/program-masuk-desa/{id}/delete', [PublikasiController::class, 'programMasukDesaDelete'])->name('admin.publikasi.program-masuk-desa.delete');
    
    // Pembangunan CRUD
    Route::get('/admin/publikasi/pembagunan', [PublikasiController::class, 'pembagunanIndex'])->name('admin.publikasi.pembagunan');
    Route::get('/admin/publikasi/pembagunan/create', [PublikasiController::class, 'pembagunanCreate'])->name('admin.publikasi.pembagunan.create');
    Route::post('/admin/publikasi/pembagunan/store', [PublikasiController::class, 'pembagunanStore'])->name('admin.publikasi.pembagunan.store');
    Route::get('/admin/publikasi/pembagunan/{id}/edit', [PublikasiController::class, 'pembagunanEdit'])->name('admin.publikasi.pembagunan.edit');
    Route::put('/admin/publikasi/pembagunan/{id}/update', [PublikasiController::class, 'pembagunanUpdate'])->name('admin.publikasi.pembagunan.update');
    Route::delete('/admin/publikasi/pembagunan/{id}/delete', [PublikasiController::class, 'pembagunanDelete'])->name('admin.publikasi.pembagunan.delete');
    
    // ========== DATA DESA CRUD ==========
    Route::get('/admin/data-desa', [DataDesaController::class, 'index'])->name('admin.data-desa');
    
    // Infografis CRUD
    Route::get('/admin/data-desa/infografis', [DataDesaController::class, 'infografisIndex'])->name('admin.data-desa.infografis');
    Route::get('/admin/data-desa/infografis/create', [DataDesaController::class, 'infografisCreate'])->name('admin.data-desa.infografis.create');
    Route::post('/admin/data-desa/infografis/store', [DataDesaController::class, 'infografisStore'])->name('admin.data-desa.infografis.store');
    Route::get('/admin/data-desa/infografis/{id}/edit', [DataDesaController::class, 'infografisEdit'])->name('admin.data-desa.infografis.edit');
    Route::put('/admin/data-desa/infografis/{id}/update', [DataDesaController::class, 'infografisUpdate'])->name('admin.data-desa.infografis.update');
    Route::delete('/admin/data-desa/infografis/{id}/delete', [DataDesaController::class, 'infografisDelete'])->name('admin.data-desa.infografis.delete');
    

});

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

// Halaman Beranda (termasuk Profil, Statistik, Wilayah, Potensi)
Route::get('/', [DesaController::class, 'beranda'])->name('beranda');



// Halaman Berita
Route::get('/berita', [DesaController::class, 'berita'])->name('berita');

// Halaman Detail Berita
Route::get('/berita/{id}', [DesaController::class, 'detailBerita'])->name('detail-berita');

// Halaman Struktur Organisasi
Route::get('/struktur-organisasi', [DesaController::class, 'strukturOrganisasi'])->name('struktur-organisasi');

// Halaman Kontak
Route::get('/kontak', [DesaController::class, 'kontak'])->name('kontak');

Route::get('/lembaga/{slug?}', function ($slug = null) {
    return redirect()->route('beranda');
})->where('slug', '.*');

// Halaman KKN-T Inovasi Desa 115
Route::get('/kkn-inovasi', [DesaController::class, 'kknInovasi'])->name('kkn-inovasi');

// Halaman Publikasi
Route::get('/publikasi', [DesaController::class, 'publikasi'])->name('publikasi');


// Sitemap XML
Route::get('/sitemap.xml', [DesaController::class, 'sitemap'])->name('sitemap');

// Clear Cache & Migrate (untuk production)
Route::get('/clear-cache', function() {
    try {
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('optimize:clear');
        return "✅ CACHE CLEARED SUCCESSFULLY!";
    } catch (\Exception $e) {
        return "❌ ERROR: " . $e->getMessage();
    }
});

Route::get('/run-migration', function() {
    try {
        Artisan::call('migrate', ['--force' => true]);
        return "✅ MIGRATION COMPLETED!";
    } catch (\Exception $e) {
        return "❌ ERROR: " . $e->getMessage();
    }
});


