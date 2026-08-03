@extends('layouts.app')

@section('head')
<style>
    #pageLoader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: opacity 0.5s ease, visibility 0.5s ease;
    }
    #pageLoader.hidden {
        opacity: 0;
        visibility: hidden;
    }
    .loader-content {
        text-align: center;
    }
    .page-spinner {
        position: relative;
        width: 100px;
        height: 100px;
        margin: 0 auto 30px;
    }
    .page-spinner-ring {
        position: absolute;
        border: 5px solid transparent;
        border-radius: 50%;
        animation: spinPage 1.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
    }
    .page-spinner-ring:nth-child(1) {
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-top-color: #1100bb;
        border-right-color: #1100bb;
        border-bottom-color: rgba(17,0,187,0.3);
        animation-duration: 1.2s;
    }
    .page-spinner-ring:nth-child(2) {
        top: 15px;
        left: 15px;
        right: 15px;
        bottom: 15px;
        border-top-color: #0d0088;
        border-right-color: #0d0088;
        border-bottom-color: rgba(13,0,136,0.3);
        animation-duration: 1.6s;
        animation-direction: reverse;
    }
    .page-spinner-ring:nth-child(3) {
        top: 30px;
        left: 30px;
        right: 30px;
        bottom: 30px;
        border-top-color: #5544ff;
        border-right-color: #5544ff;
        border-bottom-color: rgba(85,68,255,0.3);
        animation-duration: 2s;
    }
    @keyframes spinPage {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .loader-subtext {
        color: #6b7280;
        font-size: 16px;
        font-weight: 500;
    }
</style>
@endsection

@section('content')


<!-- Struktur Organisasi Section -->
<section class="py-16 sm:py-20 bg-gray-50 mt-20">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        
        <!-- Section Title Header -->
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-[#1100bb] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-blue-100 shadow-sm">
                <i class="fas fa-sitemap"></i>
                Bagan Organisasi
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-3 section-title">
                Struktur Organisasi Pemerintah Kelurahan Borong Rappoa
            </h2>
            <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto font-medium">
                Kecamatan Kindang, Kabupaten Bulukumba, Sulawesi Selatan
            </p>
        </div>

        <div class="space-y-12 max-w-6xl mx-auto">

            <!-- LEVEL 1: LURAH & SEKRETARIS LURAH -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 justify-center items-stretch" data-aos="fade-up">
                
                <!-- LURAH -->
                <div class="bg-gradient-to-br from-white via-blue-50/50 to-indigo-50/30 border-2 border-[#1100bb] rounded-2xl p-6 sm:p-8 shadow-xl hover:shadow-2xl transition-all duration-300 relative overflow-hidden flex flex-col justify-between">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-[#1100bb]/10 rounded-bl-full pointer-events-none"></div>
                    <div>
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-[#1100bb] to-blue-700 rounded-2xl flex items-center justify-center text-white text-2xl sm:text-3xl shadow-lg flex-shrink-0">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div>
                                <span class="bg-[#1100bb] text-white px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider shadow-sm">LURAH</span>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mt-2">{{ data_get($struktur_organisasi, 'lurah.nama', '-') }}</h3>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-blue-100 flex items-center justify-between text-xs text-gray-600">
                            <span class="font-semibold text-gray-500">Nomor Induk Pegawai:</span>
                            <span class="font-mono font-bold bg-white text-[#1100bb] px-3 py-1 rounded-lg border border-blue-200 shadow-xs">{{ data_get($struktur_organisasi, 'lurah.nip', '-') }}</span>
                        </div>
                    </div>
                </div>

                <!-- SEKRETARIS LURAH -->
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 sm:p-8 shadow-lg hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-gray-700 to-gray-900 rounded-2xl flex items-center justify-center text-white text-2xl sm:text-3xl shadow-lg flex-shrink-0">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div>
                                <span class="bg-gray-800 text-white px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider shadow-sm">SEKRETARIS LURAH</span>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mt-2">{{ data_get($struktur_organisasi, 'sekretaris.nama', 'SUPRIADI, SH') }}</h3>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
                            <span class="font-semibold text-gray-500">Nomor Induk Pegawai:</span>
                            <span class="font-mono font-bold bg-gray-50 text-gray-700 px-3 py-1 rounded-lg border border-gray-200">{{ data_get($struktur_organisasi, 'sekretaris.nip', 'NIP. 198212192007011006') }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- LEVEL 2: KEPALA SEKSI (KASI) -->
            <div data-aos="fade-up">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center justify-center gap-2">
                        <i class="fas fa-layer-group text-[#1100bb]"></i> Jajaran Kepala Seksi (KASI)
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach(data_get($struktur_organisasi, 'kasi', []) as $kasi)
                    <div class="bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-[#1100bb] shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="w-12 h-12 bg-blue-50 text-[#1100bb] group-hover:bg-[#1100bb] group-hover:text-white rounded-xl flex items-center justify-center text-xl mb-4 transition-colors shadow-sm">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <span class="text-xs font-bold text-[#1100bb] uppercase tracking-wider block mb-1">{{ data_get($kasi, 'jabatan') }}</span>
                            <h4 class="text-lg font-bold text-gray-900 mb-3">{{ data_get($kasi, 'nama') }}</h4>
                        </div>
                        <div class="pt-3 border-t border-gray-100 mt-2">
                            <span class="font-mono text-xs font-semibold text-gray-600 bg-gray-50 px-2.5 py-1 rounded-md block text-center border border-gray-100">{{ data_get($kasi, 'nip') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- LEVEL 3: STAF KELURAHAN -->
            <div data-aos="fade-up">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center justify-center gap-2">
                        <i class="fas fa-users text-[#1100bb]"></i> Jajaran Staf Pelaksana
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach(data_get($struktur_organisasi, 'staf', []) as $staf)
                    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm hover:shadow-lg hover:border-[#1100bb] transition-all duration-300 text-center">
                        <div class="w-14 h-14 bg-gradient-to-br from-gray-100 to-blue-50 text-[#1100bb] rounded-full flex items-center justify-center text-xl mx-auto mb-3 border border-blue-100 shadow-sm">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">STAF KELURAHAN</span>
                        <h4 class="text-base font-bold text-gray-900 mb-2">{{ data_get($staf, 'nama') }}</h4>
                        <span class="font-mono text-xs font-semibold text-gray-600 bg-gray-50 px-2.5 py-1 rounded-md inline-block border border-gray-100">{{ data_get($staf, 'nip') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- LEVEL 4: KEPALA LINGKUNGAN -->
            <div data-aos="fade-up">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center justify-center gap-2">
                        <i class="fas fa-map-location-dot text-[#1100bb]"></i> Kepala Lingkungan
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach(data_get($struktur_organisasi, 'kepala_lingkungan', []) as $lingkungan)
                    <div class="bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-[#1100bb] shadow-md hover:shadow-xl transition-all duration-300 text-center group flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 bg-gradient-to-br from-[#1100bb] to-blue-600 text-white rounded-2xl flex items-center justify-center text-xl mx-auto mb-4 shadow-md group-hover:scale-110 transition-transform">
                                <i class="fas fa-house-user"></i>
                            </div>
                            <span class="text-xs font-bold text-[#1100bb] uppercase tracking-wider block mb-1">{{ data_get($lingkungan, 'wilayah') }}</span>
                            <h4 class="text-base font-bold text-gray-900 mt-1">{{ data_get($lingkungan, 'nama') }}</h4>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <span class="text-xs text-gray-500 font-medium">Kepala Lingkungan</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</section>

<script>
    window.addEventListener('load', function() {
        const loader = document.getElementById('pageLoader');
        setTimeout(() => {
            loader.classList.add('hidden');
        }, 500);
    });
</script>
@endsection