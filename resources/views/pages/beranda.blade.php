@extends('layouts.app')

@section('head')
<style>
    /* Full Page Loading Spinner */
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
    
    /* Hero Content Slide Transitions */
    .hero-content-slide {
        transition: opacity 0.7s ease-in-out, transform 0.7s ease-in-out;
    }
    
    .hero-content-slide.opacity-0 {
        transform: translateY(20px);
    }
    
    .hero-content-slide.opacity-100 {
        transform: translateY(0);
    }
    
    /* Hero Carousel Image Fix */
    .hero-carousel {
        min-height: 100vh;
    }
    
    .carousel-slide img {
        object-fit: cover;
        object-position: center;
        width: 100%;
        height: 100%;
    }
    
    @media (max-width: 768px) {
        .hero-carousel {
            min-height: 100vh;
        }
    }
</style>
@endsection

@section('content')


<!-- Hero Header Section (Background Foto Borong Rappoa Full Screen) -->
<section class="relative text-white overflow-hidden max-w-full flex items-center justify-center min-h-screen bg-cover bg-no-repeat pt-28 pb-20 hero-carousel" style="background-image: url('{{ asset('images/hero-bg.jpg') }}'); background-position: center 50%;">
    <!-- Background Sliders (jika ada di database) -->
    @if(isset($heroSliders) && $heroSliders->count() > 0)
    <div class="absolute inset-0 z-0 carousel-container">
        @foreach($heroSliders as $index => $slider)
            <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}" data-slide="{{ $index }}">
                <img src="{{ asset($slider->image_path) }}" 
                     alt="{{ $slider->title ?? 'Kelurahan Borong Rappoa' }}" 
                     class="w-full h-full object-cover"
                     onerror="this.src='{{ asset('images/hero-bg.jpg') }}';">
                <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-[#1100bb]/30 to-black/80"></div>
            </div>
        @endforeach
    </div>
    @else
    <!-- Dark Overlay untuk Latar Belakang Foto Default -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-[#1100bb]/35 to-black/80"></div>
    @endif

    <!-- Content Utama Hero (Teks & Tombol Pembuka) -->
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 text-center" data-aos="fade-up">
        <div class="max-w-4xl mx-auto flex flex-col items-center justify-center">
            <div class="mb-4 sm:mb-6">
                <span class="inline-block px-5 sm:px-6 py-2 bg-white/10 backdrop-blur rounded-full text-xs sm:text-sm font-extrabold text-yellow-300 border border-white/20 tracking-wider shadow-xl">
                    WEBSITE RESMI
                </span>
            </div>
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-extrabold mb-5 leading-tight text-white drop-shadow-2xl px-2">
                Kelurahan Borong Rappoa
            </h1>
            <p class="text-lg sm:text-xl md:text-2xl lg:text-3xl mb-4 text-blue-100 drop-shadow-md font-semibold px-2">
                Kecamatan Kindang, Kabupaten Bulukumba, Sulawesi Selatan
            </p>
            <p class="text-sm sm:text-base md:text-lg lg:text-xl mb-10 text-white/90 drop-shadow-md max-w-3xl mx-auto leading-relaxed px-4">
                Kelurahan Mandiri, Sejahtera, dan Berbudaya Berbasis Potensi Lokal
            </p>
            
            <div class="flex flex-wrap items-center justify-center gap-4 px-4">
                <a href="#profil" class="inline-flex items-center justify-center bg-yellow-400 hover:bg-yellow-300 text-gray-900 px-8 py-3.5 sm:py-4 rounded-full font-bold text-sm sm:text-base transition shadow-2xl hover:scale-105">
                    <i class="fas fa-info-circle mr-2 text-[#1100bb]"></i>Jelajahi Informasi Kelurahan
                </a>
                <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center bg-white/10 hover:bg-white/20 text-white px-8 py-3.5 sm:py-4 rounded-full font-bold text-sm sm:text-base backdrop-blur border border-white/20 transition shadow-xl hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>

    @if(isset($heroSliders) && $heroSliders->count() > 1)
    <!-- Carousel Controls (Hanya jika ada >1 slider dari admin) -->
    <button type="button" class="carousel-btn carousel-prev absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3.5 rounded-full transition backdrop-blur-md border border-white/20 cursor-pointer shadow-lg">
        <i class="fas fa-chevron-left text-lg"></i>
    </button>
    <button type="button" class="carousel-btn carousel-next absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3.5 rounded-full transition backdrop-blur-md border border-white/20 cursor-pointer shadow-lg">
        <i class="fas fa-chevron-right text-lg"></i>
    </button>
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex space-x-2">
        @foreach($heroSliders as $index => $slider)
            <button type="button" class="carousel-indicator w-3 h-3 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-yellow-400 w-8' : 'bg-white/60 hover:bg-white' }}" data-slide="{{ $index }}"></button>
        @endforeach
    </div>
    @endif
</section>









<!-- Informasi Kelurahan Section -->
<section id="profil" class="py-16 sm:py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        
        <!-- Stats Floating -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 mb-12 sm:mb-16" data-aos="fade-up">
                <div class="bg-gradient-to-br from-white to-blue-50 border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 sm:p-6 shadow-lg hover:shadow-xl text-center transition-all duration-300 transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4 shadow-lg">
                    <i class="fas fa-users text-xl sm:text-2xl text-white"></i>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-gray-800">{{ $statistik['jumlah_penduduk'] }}</div>
                <div class="text-xs sm:text-sm text-gray-600 font-medium">Penduduk</div>
            </div>
    
            <div class="bg-gradient-to-br from-white to-blue-50 border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 sm:p-6 shadow-lg hover:shadow-xl text-center transition-all duration-300 transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4 shadow-lg">
                    <i class="fas fa-home text-xl sm:text-2xl text-white"></i>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-gray-800">{{ $statistik['jumlah_dusun'] }}</div>
                <div class="text-xs sm:text-sm text-gray-600 font-medium">Dusun</div>
            </div>
    
            <div class="bg-gradient-to-br from-white to-blue-50 border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 sm:p-6 shadow-lg hover:shadow-xl text-center transition-all duration-300 transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4 shadow-lg">
                    <i class="fas fa-map text-xl sm:text-2xl text-white"></i>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-gray-800">{{ $desa['luas_wilayah'] }}</div>
                <div class="text-xs sm:text-sm text-gray-600 font-medium">Luas Wilayah</div>
            </div>
    
            <div class="bg-gradient-to-br from-white to-blue-50 border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 sm:p-6 shadow-lg hover:shadow-xl text-center transition-all duration-300 transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4 shadow-lg">
                    <i class="fas fa-briefcase text-xl sm:text-2xl text-white"></i>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-gray-800">72</div>
                <div class="text-xs sm:text-sm text-gray-600 font-medium">UMKM</div>
            </div>
        </div>
        <!-- Tabel Data Penduduk Kelurahan Borong Rappoa -->
        <div class="mb-16 sm:mb-20" data-aos="fade-up">
            <div class="text-center mb-8">
                <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-[#1100bb] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-3 border border-blue-100 shadow-sm">
                    <i class="fas fa-table"></i>
                    Tabel Data Penduduk
                </span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-3 section-title">
                    Data Penduduk Kelurahan Borong Rappoa
                </h2>
                <p class="text-gray-600 text-sm sm:text-base max-w-2xl mx-auto px-4">
                    Rincian data jumlah penduduk per wilayah di Kelurahan Borong Rappoa berdasarkan jenis kelamin
                </p>
            </div>

            <div class="max-w-4xl mx-auto overflow-x-auto rounded-2xl shadow-xl border-2 border-gray-900 bg-white">
                <table class="w-full text-center border-collapse text-sm sm:text-base font-semibold">
                    <thead>
                        <!-- Header Utama Berwarna Biru Sesuai Theme Website -->
                        <tr class="bg-[#1100bb] text-white font-black border-b-2 border-gray-900 text-base sm:text-lg uppercase">
                            <th colspan="2" class="py-3.5 px-4 border-r-2 border-gray-900 tracking-wider">DATA PENDUDUK</th>
                            <th colspan="2" class="py-3.5 px-4 tracking-wider">KELURAHAN BORONGRAPPOA</th>
                        </tr>
                        <!-- Header Kolom -->
                        <tr class="bg-blue-50 text-gray-900 font-bold border-b-2 border-gray-900 text-xs sm:text-sm tracking-wider uppercase">
                            <th class="py-3 px-4 border-r-2 border-gray-900 text-left sm:text-center w-1/3">WILAYAH</th>
                            <th class="py-3 px-4 border-r-2 border-gray-900">LAKI-LAKI</th>
                            <th class="py-3 px-4 border-r-2 border-gray-900">PEREMPUAN</th>
                            <th class="py-3 px-4">JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-gray-900 text-gray-900 font-medium">
                        <tr class="hover:bg-blue-50/60 transition-colors">
                            <td class="py-3 px-4 border-r-2 border-gray-900 text-left sm:text-center font-bold">BORONGRAPPOA</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">524</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">536</td>
                            <td class="py-3 px-4 font-bold text-[#1100bb]">1060</td>
                        </tr>
                        <tr class="hover:bg-blue-50/60 transition-colors bg-gray-50/50">
                            <td class="py-3 px-4 border-r-2 border-gray-900 text-left sm:text-center font-bold">BATURAPA</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">393</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">405</td>
                            <td class="py-3 px-4 font-bold text-[#1100bb]">798</td>
                        </tr>
                        <tr class="hover:bg-blue-50/60 transition-colors">
                            <td class="py-3 px-4 border-r-2 border-gray-900 text-left sm:text-center font-bold">BANGSALAYYA</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">579</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">611</td>
                            <td class="py-3 px-4 font-bold text-[#1100bb]">1190</td>
                        </tr>
                        <tr class="hover:bg-blue-50/60 transition-colors bg-gray-50/50">
                            <td class="py-3 px-4 border-r-2 border-gray-900 text-left sm:text-center font-bold">BENTENG SENGGANG</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">680</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">736</td>
                            <td class="py-3 px-4 font-bold text-[#1100bb]">1416</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-100 text-gray-900 font-extrabold border-t-2 border-gray-900 text-base sm:text-lg">
                            <td class="py-3 px-4 border-r-2 border-gray-900 text-left sm:text-center">JUMLAH</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">2176</td>
                            <td class="py-3 px-4 border-r-2 border-gray-900">2288</td>
                            <td class="py-3 px-4 text-[#1100bb]">4464</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Section Title -->
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-4 section-title">
                Informasi Kelurahan Borong Rappoa
            </h2>
            <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto px-4">
                Mengenal lebih dekat tentang sejarah, visi, misi, dan informasi lengkap Kelurahan Borong Rappoa
            </p>
        </div>

        <!-- Letak Geografis & Administrasi Kelurahan Borong Rappoa -->
        <div class="mb-12" data-aos="fade-up">
            <div class="w-full max-w-6xl mx-auto">
                <div class="bg-gradient-to-br from-white via-blue-50/30 to-indigo-50/20 border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 md:p-10 shadow-lg transition-all duration-300">
                    
                    <!-- Header Section -->
                    <div class="flex items-center mb-8">
                        <div class="w-14 h-14 md:w-16 md:h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl md:text-3xl mr-4 flex-shrink-0 shadow-lg">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div>
                            <h3 class="text-xl md:text-2xl font-bold text-gray-800">Letak Geografis & Administrasi</h3>
                            <p class="text-gray-500 text-sm">Kelurahan Borong Rappoa, Kecamatan Kindang, Kabupaten Bulukumba</p>
                        </div>
                    </div>

                    <!-- Highlight Kondisi Wilayah -->
                    <div class="mb-8 p-4 md:p-5 bg-gradient-to-r from-[#1100bb]/10 via-blue-50 to-indigo-50 border-l-4 border-[#1100bb] rounded-r-xl shadow-sm">
                        <div class="flex items-start">
                            <i class="fas fa-mountain text-[#1100bb] text-xl mt-1 mr-3 flex-shrink-0"></i>
                            <p class="text-gray-700 text-sm md:text-base leading-relaxed">
                                <strong class="text-gray-900 font-bold">Kondisi & Geografis Wilayah:</strong> Kelurahan Borong Rappoa terletak di wilayah pegunungan, tepatnya berada di lereng Gunung Battang dengan panorama alam pegunungan yang asri dan hawa yang sejuk.
                            </p>
                        </div>
                    </div>

                    <!-- Grid Data Administrasi & Koordinat -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Kartu Data Administrasi -->
                        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm hover:shadow-md transition">
                            <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
                                <span class="w-9 h-9 rounded-lg bg-blue-100 text-[#1100bb] flex items-center justify-center mr-3 font-bold">
                                    <i class="fas fa-landmark"></i>
                                </span>
                                <h4 class="font-bold text-gray-800 text-base">Data Administrasi</h4>
                            </div>
                            <ul class="space-y-2.5 text-sm text-gray-700">
                                <li class="flex justify-between items-center py-1 border-b border-gray-50">
                                    <span class="text-gray-500 flex items-center"><i class="fas fa-flag text-xs mr-2 text-blue-500"></i>Negara</span>
                                    <span class="font-semibold text-gray-800">Indonesia 🇮🇩</span>
                                </li>
                                <li class="flex justify-between items-center py-1 border-b border-gray-50">
                                    <span class="text-gray-500 flex items-center"><i class="fas fa-map text-xs mr-2 text-blue-500"></i>Provinsi</span>
                                    <span class="font-semibold text-gray-800">Sulawesi Selatan</span>
                                </li>
                                <li class="flex justify-between items-center py-1 border-b border-gray-50">
                                    <span class="text-gray-500 flex items-center"><i class="fas fa-city text-xs mr-2 text-blue-500"></i>Kabupaten</span>
                                    <span class="font-semibold text-gray-800">Bulukumba</span>
                                </li>
                                <li class="flex justify-between items-center py-1 border-b border-gray-50">
                                    <span class="text-gray-500 flex items-center"><i class="fas fa-building text-xs mr-2 text-blue-500"></i>Kecamatan</span>
                                    <span class="font-semibold text-gray-800">Kindang (Ibu Kota)</span>
                                </li>
                                <li class="flex justify-between items-center py-1 border-b border-gray-50">
                                    <span class="text-gray-500 flex items-center"><i class="fas fa-mail-bulk text-xs mr-2 text-blue-500"></i>Kode Pos</span>
                                    <span class="font-bold text-[#1100bb] bg-blue-50 px-2.5 py-0.5 rounded-full text-xs">92517</span>
                                </li>
                                <li class="flex justify-between items-center py-1">
                                    <span class="text-gray-500 flex items-center"><i class="fas fa-fingerprint text-xs mr-2 text-blue-500"></i>Kode Kemendagri</span>
                                    <span class="font-bold text-gray-800 bg-gray-100 px-2.5 py-0.5 rounded-full text-xs font-mono">73.02.080.1001</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Kartu Koordinat & Ketinggian -->
                        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm hover:shadow-md transition">
                            <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
                                <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center mr-3 font-bold">
                                    <i class="fas fa-compass"></i>
                                </span>
                                <h4 class="font-bold text-gray-800 text-base">Koordinat & Elevasi</h4>
                            </div>
                            <ul class="space-y-3 text-sm text-gray-700">
                                <li class="py-2.5 px-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <div class="text-xs text-gray-500 font-medium mb-1 flex items-center">
                                        <i class="fas fa-crosshairs text-indigo-500 mr-2"></i>Koordinat Geografis
                                    </div>
                                    <div class="font-mono font-bold text-gray-800 text-xs sm:text-sm">
                                        5° 22' 21.11" S &nbsp;|&nbsp; 119° 57' 30" E
                                    </div>
                                </li>
                                <li class="flex justify-between items-center py-2.5 px-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <span class="text-gray-500 flex items-center text-xs font-medium"><i class="fas fa-mountain text-indigo-500 mr-2"></i>Elevasi / Ketinggian</span>
                                    <span class="font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full text-xs">1.125 mdpl</span>
                                </li>
                                <li class="flex justify-between items-center py-2.5 px-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <span class="text-gray-500 flex items-center text-xs font-medium"><i class="fas fa-clock text-indigo-500 mr-2"></i>Zona Waktu</span>
                                    <span class="font-bold text-amber-700 bg-amber-50 px-3 py-1 rounded-full text-xs">WITA (UTC+8)</span>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Batas Wilayah Kelurahan Borong Rappoa -->
        <div class="mb-16" data-aos="fade-up" data-aos-delay="100">
            <div class="w-full max-w-6xl mx-auto">
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 md:p-10 shadow-lg transition-all duration-300">
                    <div class="flex items-center mb-8">
                        <div class="w-14 h-14 md:w-16 md:h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl md:text-3xl mr-4 flex-shrink-0 shadow-lg">
                            <i class="fas fa-compass"></i>
                        </div>
                        <div>
                            <h3 class="text-xl md:text-2xl font-bold text-gray-800">Batas Wilayah</h3>
                            <p class="text-gray-500 text-sm">Kelurahan Borong Rappoa</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Timur -->
                        <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 hover:shadow-md transition-all duration-300">
                            <div class="w-10 h-10 bg-[#1100bb] rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-arrow-right text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-800 text-sm uppercase tracking-wide">Sebelah Timur</div>
                                <div class="text-gray-600 text-sm mt-1">Desa Antigua, Desa Sipaenre, Desa Garuntungan</div>
                            </div>
                        </div>
                        <!-- Utara -->
                        <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 hover:shadow-md transition-all duration-300">
                            <div class="w-10 h-10 bg-[#1100bb] rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-arrow-up text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-800 text-sm uppercase tracking-wide">Sebelah Utara</div>
                                <div class="text-gray-600 text-sm mt-1">Desa Kindang, Desa Orogading</div>
                            </div>
                        </div>
                        <!-- Selatan -->
                        <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 hover:shadow-md transition-all duration-300">
                            <div class="w-10 h-10 bg-[#1100bb] rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-arrow-down text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-800 text-sm uppercase tracking-wide">Sebelah Selatan</div>
                                <div class="text-gray-600 text-sm mt-1">Desa Pattaneteang, Kab. Bantaeng</div>
                            </div>
                        </div>
                        <!-- Barat -->
                        <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 hover:shadow-md transition-all duration-300">
                            <div class="w-10 h-10 bg-[#1100bb] rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-arrow-left text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-800 text-sm uppercase tracking-wide">Sebelah Barat</div>
                                <div class="text-gray-600 text-sm mt-1">Desa Topi, Kab. Gowa</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
        <!-- Informasi Dasar -->
        <!--<div class="grid md:grid-cols-2 gap-8 mb-16" data-aos="fade-up">-->
        <!--    <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-xl p-8 shadow-md transition">-->
        <!--        <h3 class="text-2xl font-bold text-gray-800 mb-6">Informasi Umum</h3>-->
        <!--        <div class="space-y-4">-->
        <!--            <div class="flex items-start">-->
        <!--                <i class="fas fa-map-marker-alt text-[#1100bb] mt-1 mr-4 text-xl"></i>-->
        <!--                <div>-->
        <!--                    <div class="font-semibold text-gray-800">Alamat</div>-->
        <!--                    <div class="text-gray-600">{{ $desa['alamat'] }}</div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--            <div class="flex items-start">-->
        <!--                <i class="fas fa-envelope text-[#1100bb] mt-1 mr-4 text-xl"></i>-->
        <!--                <div>-->
        <!--                    <div class="font-semibold text-gray-800">Email</div>-->
        <!--                    <div class="text-gray-600">{{ $desa['email'] }}</div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--            <div class="flex items-start">-->
        <!--                <i class="fas fa-phone text-[#1100bb] mt-1 mr-4 text-xl"></i>-->
        <!--                <div>-->
        <!--                    <div class="font-semibold text-gray-800">Telepon</div>-->
        <!--                    <div class="text-gray-600">{{ $desa['telepon'] }}</div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--            <div class="flex items-start">-->
        <!--                <i class="fas fa-expand text-[#1100bb] mt-1 mr-4 text-xl"></i>-->
        <!--                <div>-->
        <!--                    <div class="font-semibold text-gray-800">Luas Wilayah</div>-->
        <!--                    <div class="text-gray-600">{{ $desa['luas_wilayah'] }}</div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->

        <!--    <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-xl p-8 shadow-md transition">-->
        <!--        <h3 class="text-2xl font-bold text-gray-800 mb-6">Batas Wilayah</h3>-->
        <!--        <div class="space-y-4">-->
        <!--            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">-->
        <!--                <div class="flex items-center">-->
        <!--                    <i class="fas fa-arrow-up text-[#1100bb] mr-3 text-xl"></i>-->
        <!--                    <span class="font-semibold text-gray-800">Utara</span>-->
        <!--                </div>-->
        <!--                <span class="text-gray-600">{{ $desa['batas_wilayah']['utara'] }}</span>-->
        <!--            </div>-->
        <!--            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">-->
        <!--                <div class="flex items-center">-->
        <!--                    <i class="fas fa-arrow-down text-blue-600 mr-3 text-xl"></i>-->
        <!--                    <span class="font-semibold text-gray-800">Selatan</span>-->
        <!--                </div>-->
        <!--                <span class="text-gray-600">{{ $desa['batas_wilayah']['selatan'] }}</span>-->
        <!--            </div>-->
        <!--            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">-->
        <!--                <div class="flex items-center">-->
        <!--                    <i class="fas fa-arrow-right text-blue-700 mr-3 text-xl"></i>-->
        <!--                    <span class="font-semibold text-gray-800">Timur</span>-->
        <!--                </div>-->
        <!--                <span class="text-gray-600">{{ $desa['batas_wilayah']['timur'] }}</span>-->
        <!--            </div>-->
        <!--            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">-->
        <!--                <div class="flex items-center">-->
        <!--                    <i class="fas fa-arrow-left text-blue-800 mr-3 text-xl"></i>-->
        <!--                    <span class="font-semibold text-gray-800">Barat</span>-->
        <!--                </div>-->
        <!--                <span class="text-gray-600">{{ $desa['batas_wilayah']['barat'] }}</span>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        
    
        <!-- Sejarah Kelurahan (Desain Estetik & Rapi) -->
        <div class="mb-16" data-aos="fade-up">
            <div class="bg-gradient-to-br from-white via-blue-50/20 to-indigo-50/10 border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 md:p-10 shadow-lg transition-all duration-300">
                
                <!-- Section Header -->
                <div class="flex items-center mb-8 pb-4 border-b border-gray-100">
                    <div class="w-14 h-14 md:w-16 md:h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl md:text-3xl mr-4 flex-shrink-0 shadow-lg">
                        <i class="fas fa-history"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl md:text-3xl font-bold text-gray-800">Sejarah & Asal-Usul Kelurahan</h3>
                        <p class="text-gray-500 text-sm">Rekam jejak sejarah, asal-usul nama, dan perkembangan Kelurahan Borong Rappoa</p>
                    </div>
                </div>

                <!-- 3 Kartu Sub-Sejarah -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- 1. Asal-Usul Nama -->
                    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center mb-4">
                                <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mr-3 font-bold shadow-sm">
                                    <i class="fas fa-signature text-lg"></i>
                                </span>
                                <h4 class="font-bold text-gray-800 text-lg">Asal-Usul Nama</h4>
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                Berasal dari <strong class="text-gray-800">Bahasa Konjo</strong> (bahasa daerah dominan):
                            </p>
                            <div class="space-y-2.5 mb-4">
                                <div class="flex items-center p-2.5 bg-amber-50/60 rounded-lg border border-amber-100">
                                    <span class="w-7 h-7 bg-amber-500 text-white rounded-md flex items-center justify-center font-bold text-xs mr-2.5 shadow">🌳</span>
                                    <span class="text-xs sm:text-sm font-semibold text-gray-800"><strong class="text-amber-900">Borong:</strong> Hutan</span>
                                </div>
                                <div class="flex items-center p-2.5 bg-amber-50/60 rounded-lg border border-amber-100">
                                    <span class="w-7 h-7 bg-amber-500 text-white rounded-md flex items-center justify-center font-bold text-xs mr-2.5 shadow">🌴</span>
                                    <span class="text-xs sm:text-sm font-semibold text-gray-800"><strong class="text-amber-900">Rappoa:</strong> Pinang</span>
                                </div>
                            </div>
                            <p class="text-gray-600 text-xs leading-relaxed italic bg-gray-50 p-3 rounded-lg border border-gray-100">
                                "Merujuk pada kawasan hutan yang dahulunya banyak ditumbuhi pohon pinang."
                            </p>
                        </div>
                    </div>

                    <!-- 2. Pembentukan & Penduduk Awal -->
                    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center mb-4">
                                <span class="w-10 h-10 rounded-xl bg-blue-100 text-[#1100bb] flex items-center justify-center mr-3 font-bold shadow-sm">
                                    <i class="fas fa-users-between-lines text-lg"></i>
                                </span>
                                <h4 class="font-bold text-gray-800 text-lg">Pembentukan & Penduduk</h4>
                            </div>
                            <div class="inline-block bg-blue-50 text-[#1100bb] px-3 py-1 rounded-full text-xs font-bold mb-3">
                                <i class="far fa-calendar-alt mr-1"></i> Awal Tahun 1900-an
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                Pemukiman mulai terbentuk dari migran etnis <strong class="text-gray-800">Bugis & Makassar</strong> dari Sinjai dan Gowa.
                            </p>
                            <div class="p-3 bg-blue-50/40 rounded-lg border border-blue-100 text-xs text-gray-700 leading-relaxed">
                                <i class="fas fa-seedling text-[#1100bb] mr-1.5"></i>
                                Sejak awal kedatangannya, masyarakat menggantungkan hidup pada sektor <strong>pertanian & pemanfaatan lahan hutan</strong>.
                            </div>
                        </div>
                    </div>

                    <!-- 3. Geografis & Pertanian -->
                    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center mb-4">
                                <span class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mr-3 font-bold shadow-sm">
                                    <i class="fas fa-mountain-sun text-lg"></i>
                                </span>
                                <h4 class="font-bold text-gray-800 text-lg">Geografis & Komoditas</h4>
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed mb-3">
                                Berada di ketinggian <strong class="text-emerald-800">600 – 1.500 mdpl</strong> lereng Gunung Battang.
                            </p>
                            <div class="space-y-2">
                                <div class="p-2.5 bg-emerald-50/60 rounded-lg border border-emerald-100">
                                    <div class="text-xs font-bold text-emerald-900 mb-1"><i class="fas fa-coffee mr-1 text-emerald-600"></i> Kopi Unggulan:</div>
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="bg-white text-emerald-800 px-2 py-0.5 rounded text-xs font-semibold border border-emerald-200">Kopi Na’na</span>
                                        <span class="bg-white text-emerald-800 px-2 py-0.5 rounded text-xs font-semibold border border-emerald-200">Kopi Kawali</span>
                                    </div>
                                </div>
                                <div class="p-2.5 bg-emerald-50/60 rounded-lg border border-emerald-100 text-xs text-gray-700">
                                    <strong class="text-emerald-900">Hasil Utama Lain:</strong> Cengkeh, Padi, dan Porang.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- Visi dan Misi Kelurahan (Desain Estetik & Rapi) -->
        <div class="grid lg:grid-cols-12 gap-8 items-stretch" data-aos="fade-up">
            
            <!-- Visi Card -->
            <div class="lg:col-span-5 bg-gradient-to-br from-white via-blue-50/40 to-indigo-50/20 rounded-2xl p-6 md:p-8 shadow-lg border-2 border-gray-200 hover:border-[#1100bb] transition-all duration-300 relative overflow-hidden flex flex-col justify-between">
                <!-- Background decoration icon -->
                <div class="absolute -right-6 -bottom-6 text-blue-100/40 text-9xl pointer-events-none select-none">
                    <i class="fas fa-eye"></i>
                </div>
                
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0 shadow-lg">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <span class="text-xs text-[#1100bb] font-bold uppercase tracking-wider">Arah & Tujuan</span>
                            <h3 class="text-2xl font-bold text-gray-800">Visi Kelurahan</h3>
                        </div>
                    </div>
                    
                    <div class="relative bg-white/90 backdrop-blur-sm p-6 rounded-xl border border-blue-100 shadow-sm my-2">
                        <i class="fas fa-quote-left text-blue-200 text-3xl absolute -top-3 left-4"></i>
                        <p class="text-gray-800 text-base md:text-lg leading-relaxed font-semibold italic text-justify relative z-10 pt-2">
                            "{{ $profil['visi'] }}"
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-blue-100 flex items-center text-xs font-semibold text-gray-500">
                    <i class="fas fa-shield-alt text-[#1100bb] mr-2"></i> Pedoman Pembangunan Kelurahan Borong Rappoa
                </div>
            </div>

            <!-- Misi Card -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-6 md:p-8 shadow-lg border-2 border-gray-200 hover:border-[#1100bb] transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="w-14 h-14 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0 shadow-lg">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div>
                        <span class="text-xs text-[#1100bb] font-bold uppercase tracking-wider">Langkah Strategis</span>
                        <h3 class="text-2xl font-bold text-gray-800">Misi Kelurahan</h3>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach($profil['misi'] as $index => $misi)
                    <div class="flex items-start p-3.5 rounded-xl bg-gray-50/70 hover:bg-blue-50/60 border border-gray-100 hover:border-blue-200 transition-all duration-200 group">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-gradient-to-br from-[#1100bb] to-blue-600 text-white rounded-xl mr-3.5 flex-shrink-0 font-bold text-xs sm:text-sm shadow-md group-hover:scale-105 transition-transform">
                            {{ $index + 1 }}
                        </span>
                        <span class="text-gray-700 text-sm md:text-base leading-relaxed text-justify group-hover:text-gray-900 font-medium pt-0.5">{{ $misi }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Potensi Kelurahan -->
<section class="py-16 sm:py-20 bg-gray-50/50">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <!-- Section Title -->
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-[#1100bb] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-blue-100 shadow-sm">
                <i class="fas fa-gem"></i>
                Potensi Kelurahan
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-4 section-title">
                Potensi & Unggulan Kelurahan
            </h2>
            <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
                Sumber daya alam, komoditas unggulan, dan sektor ekonomi kebanggaan Kelurahan Borong Rappoa
            </p>
        </div>

        <!-- Grid Potensi dengan Desain Kartu Visual & Ikon Jelas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-20">
            @foreach($potensi as $index => $item)
            <div class="group bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-md hover:shadow-2xl hover:border-[#1100bb] transition-all duration-300 transform hover:-translate-y-1.5 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ $index * 80 }}">
                <div>
                    <div class="w-16 h-16 bg-gradient-to-br {{ $item['bg_gradient'] ?? 'from-[#1100bb] to-blue-600' }} rounded-2xl flex items-center justify-center text-white text-2xl mb-5 shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas {{ $item['icon'] ?? 'fa-star' }}"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-[#1100bb] transition-colors">{{ $item['judul'] }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed text-justify">{{ $item['deskripsi'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Fasilitas Kelurahan -->
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-50 to-teal-50 text-emerald-700 px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-emerald-100 shadow-sm">
                <i class="fas fa-building-user"></i>
                Fasilitas Publik
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-4 section-title">
                Fasilitas Kelurahan
            </h2>
            <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
                Sarana dan prasarana umum pendukung kegiatan dan pelayanan masyarakat
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-6">
            @foreach($fasilitas as $index => $item)
            <div class="group bg-white rounded-2xl p-6 border border-gray-200 shadow-sm hover:shadow-xl hover:border-emerald-500 transition-all duration-300 text-center flex flex-col items-center justify-center" data-aos="fade-up" data-aos-delay="{{ $index * 80 }}">
                <div class="w-14 h-14 bg-gradient-to-br {{ $item['bg_gradient'] ?? 'from-emerald-500 to-teal-600' }} rounded-2xl flex items-center justify-center text-white text-xl mb-3 shadow-md group-hover:scale-110 transition-transform">
                    <i class="fas {{ $item['icon'] ?? 'fa-building' }}"></i>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-gray-800 leading-tight">{{ $item['nama'] }}</h3>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    // Hide page loader setelah halaman selesai dimuat
    window.addEventListener('load', function() {
        const loader = document.getElementById('pageLoader');
        setTimeout(() => {
            loader.classList.add('hidden');
        }, 500);
    });
    
    // Hero Carousel Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.carousel-slide');
        const contentSlides = document.querySelectorAll('.hero-content-slide');
        const indicators = document.querySelectorAll('.carousel-indicator');
        const prevBtn = document.querySelector('.carousel-prev');
        const nextBtn = document.querySelector('.carousel-next');
        const carousel = document.querySelector('.hero-carousel');
        
        if (slides.length <= 1) return; // Skip carousel if only 1 or no slides
        
        let currentSlide = 0;
        let autoSlideInterval;
        let isPaused = false;
        
        // Function to show specific slide
        function showSlide(index) {
            // Hide all background slides
            slides.forEach(slide => {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            });
            
            // Update indicators
            indicators.forEach(indicator => {
                indicator.classList.remove('bg-white');
                indicator.classList.add('bg-white', 'bg-opacity-50');
            });
            
            // Show current background slide
            slides[index].classList.remove('opacity-0');
            slides[index].classList.add('opacity-100');
            indicators[index].classList.remove('bg-opacity-50');
            indicators[index].classList.add('bg-white');
            
    // Hero Carousel Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.carousel-slide');
        const contentSlides = document.querySelectorAll('.hero-content-slide');
        const indicators = document.querySelectorAll('.carousel-indicator');
        const prevBtn = document.querySelector('.carousel-prev');
        const nextBtn = document.querySelector('.carousel-next');
        const carousel = document.querySelector('.hero-carousel');
        
        if (slides.length <= 1) return;
        
        let currentSlide = 0;
        let autoSlideInterval;
        let isPaused = false;
        
        function showSlide(index) {
            slides.forEach(slide => {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            });
            
            indicators.forEach(indicator => {
                indicator.classList.remove('bg-yellow-400', 'w-8');
                indicator.classList.add('bg-white/60');
            });
            
            slides[index].classList.remove('opacity-0');
            slides[index].classList.add('opacity-100');
            
            if (indicators[index]) {
                indicators[index].classList.remove('bg-white/60');
                indicators[index].classList.add('bg-yellow-400', 'w-8');
            }
            
            contentSlides.forEach((content) => {
                const slideIndex = content.getAttribute('data-content-slide');
                if (slideIndex === String(index)) {
                    content.classList.remove('hidden', 'opacity-0');
                    content.classList.add('flex', 'opacity-100');
                } else if (slideIndex !== 'default') {
                    content.classList.add('hidden', 'opacity-0');
                    content.classList.remove('flex', 'opacity-100');
                }
            });
            
            currentSlide = index;
        }
        
        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }
        
        function prevSlide() {
            let prev = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(prev);
        }
        
        function startAutoSlide() {
            autoSlideInterval = setInterval(nextSlide, 5000);
        }
        
        function stopAutoSlide() {
            clearInterval(autoSlideInterval);
        }
        
        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                prevSlide();
                stopAutoSlide();
                if (!isPaused) startAutoSlide();
            });
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                nextSlide();
                stopAutoSlide();
                if (!isPaused) startAutoSlide();
            });
        }
        
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', function() {
                showSlide(index);
                stopAutoSlide();
                if (!isPaused) startAutoSlide();
            });
        });
        
        if (carousel) {
            carousel.addEventListener('mouseenter', function() {
                isPaused = true;
                stopAutoSlide();
            });
            carousel.addEventListener('mouseleave', function() {
                isPaused = false;
                startAutoSlide();
            });
        }
        
        startAutoSlide();
    });
</script>
@endsection