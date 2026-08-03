<?php

namespace App\Providers;

use App\Http\Controllers\DesaController;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view) {
            $desaData = [];

            try {
                $desaData = app(DesaController::class)->getDataDesa();
            } catch (\Throwable $e) {
                $desaData = [];
            }

            $defaults = [
                'desa' => $desaData['desa'] ?? [],
                'profil' => $desaData['profil'] ?? [],
                'statistik' => $desaData['statistik'] ?? [],
                'demografi' => $desaData['demografi'] ?? [],
                'dusun' => $desaData['dusun'] ?? [],
                'potensi' => $desaData['potensi'] ?? [],
                'fasilitas' => $desaData['fasilitas'] ?? [],
                'heroSliders' => collect([]),
                'galeri' => [],
                'berita' => [],
                'videos' => collect([]),
                'sosial_media' => [],
                'struktur_organisasi' => [],
                'recentPosts' => collect([]),
                'peraturanDesa' => collect([]),
                'keputusanKepalaDesa' => collect([]),
                'apbDesa' => collect([]),
                'realisasiApb' => collect([]),
                'rpjmdes' => collect([]),
                'rkpd' => collect([]),
                'transparansi' => collect([]),
                'programMasukDesa' => collect([]),
                'pembagunan' => collect([]),
                'informasiHukum' => collect([]),
                'infografis' => collect([]),
                'lembaga' => null,
            ];

            $view->with(array_merge($defaults, $view->getData()));
        });
    }
}
