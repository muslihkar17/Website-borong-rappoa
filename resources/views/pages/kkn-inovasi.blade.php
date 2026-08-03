@extends('layouts.app')

@section('title', 'KKN-T Gelombang 116 UNHAS - Kelurahan Borong Rappoa')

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


<!-- KKN Hero Section -->
<section class="py-20 bg-gray-50 mt-20">
    <div class="container mx-auto px-4 lg:px-8 max-w-full overflow-hidden">
        <!-- Section Title -->
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-[#1100bb] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-blue-100 shadow-sm">
                <i class="fas fa-graduation-cap"></i>
                KKN-T Gelombang 116 UNHAS
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-4 section-title">
                KKN Tematik Universitas Hasanuddin Gelombang 116
            </h2>
            <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
                Kelurahan Borong Rappoa, Kecamatan Kindang, Kabupaten Bulukumba, Sulawesi Selatan
            </p>
        </div>

        <!-- Foto Tim KKN -->
        <div class="max-w-5xl mx-auto mb-16" data-aos="fade-up">
            <div class="bg-white border-2 border-[#1100bb]/20 rounded-2xl overflow-hidden shadow-xl">
                <div class="relative w-full overflow-hidden bg-[#1100bb]">
                    @if(file_exists(public_path('images/kkn/tim-kkn.jpg')))
                        <img src="{{ asset('images/kkn/tim-kkn.jpg') }}" alt="Tim KKN-T Gelombang 116 UNHAS Kelurahan Borong Rappoa - Donggia" class="w-full h-auto max-h-[650px] object-cover object-center">
                    @else
                        <div class="text-center text-white p-8">
                            <i class="fas fa-users-gear text-6xl mb-4 text-yellow-400"></i>
                            <p class="text-2xl font-bold">Tim KKN-T Gelombang 116 UNHAS</p>
                            <p class="text-sm mt-2 opacity-90">Kelurahan Borong Rappoa</p>
                        </div>
                    @endif
                </div>
                <div class="p-4 sm:p-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-t border-blue-100">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <i class="fas fa-university text-[#1100bb] text-xl"></i>
                            <span class="text-gray-800 font-bold text-sm sm:text-base">Universitas Hasanuddin</span>
                        </div>
                        <div class="flex items-center justify-center space-x-2">
                            <i class="fas fa-user-graduate text-[#1100bb] text-xl"></i>
                            <span class="text-gray-800 font-bold text-sm sm:text-base">7 Mahasiswa KKN</span>
                        </div>
                        <div class="flex items-center justify-center space-x-2">
                            <i class="fas fa-location-dot text-[#1100bb] text-xl"></i>
                            <span class="text-gray-800 font-bold text-sm sm:text-base">Kelurahan Borong Rappoa</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tentang KKN -->
        <div class="max-w-4xl mx-auto mb-16" data-aos="fade-up">
            <div class="bg-white border-2 border-gray-200 rounded-2xl p-6 sm:p-8 shadow-md hover:border-[#1100bb] transition-all duration-300">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-50 text-[#1100bb] rounded-2xl mb-4 shadow-sm">
                        <i class="fas fa-circle-info text-2xl"></i>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2">Tentang Program KKN-T Gel. 116</h3>
                </div>
                <div class="prose prose-lg max-w-none text-gray-700 text-justify leading-relaxed text-sm sm:text-base space-y-4">
                    <p>
                        <strong>Kuliah Kerja Nyata Tematik (KKN-T) Gelombang 116 Universitas Hasanuddin</strong> di Kelurahan Borong Rappoa, Kecamatan Kindang, Kabupaten Bulukumba merupakan wujud nyata pengabdian mahasiswa kepada masyarakat. 
                    </p>
                    <p>
                        Tim mahasiswa terdiri dari berbagai latar belakang disiplin ilmu (Teknik Pertanian, Ilmu Tanah, Akuntansi, Hukum Administrasi Negara, Peternakan, Sistem Informasi, dan Teknik Lingkungan) yang berkolaborasi untuk melaksanakan berbagai inovasi dan program kerja bermanfaat bagi masyarakat Kelurahan Borong Rappoa.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Kerja Kelompok Section -->
<section class="py-16 bg-gradient-to-b from-blue-50/60 via-indigo-50/30 to-white border-y border-blue-100">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <!-- Section Title -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-100 to-indigo-100 text-[#1100bb] px-5 py-2 rounded-full text-xs font-black uppercase tracking-wider mb-4 border border-blue-200 shadow-sm">
                <i class="fas fa-users-gear"></i>
                Program Kelompok
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-3">Program Kerja Kelompok KKN-T 116</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm sm:text-base font-medium">Program inovasi unggulan yang dilaksanakan secara kolaboratif oleh seluruh tim mahasiswa KKN-T Gelombang 116 UNHAS di Kelurahan Borong Rappoa</p>
        </div>

        <!-- 2 Cards Program Kerja Kelompok -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Proker Kelompok 1: ECO-PRESS -->
            <div class="bg-white border-2 border-emerald-500/30 hover:border-emerald-500 rounded-3xl p-6 sm:p-8 shadow-lg hover:shadow-2xl transition-all duration-300 relative overflow-hidden flex flex-col justify-between group" data-aos="fade-up">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-bl-full pointer-events-none group-hover:scale-110 transition-transform"></div>
                <div>
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg flex-shrink-0">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <div>
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-black px-3 py-1 rounded-full border border-emerald-200 uppercase tracking-wider">PROGRAM KELOMPOK 1</span>
                            <h3 class="text-xl sm:text-2xl font-black text-gray-900 mt-2 leading-tight">ECO-PRESS</h3>
                        </div>
                    </div>
                    <h4 class="text-base font-bold text-emerald-700 mb-3 leading-snug">
                        Modernisasi Pengelolaan Sampah Anorganik Desa Melalui Alat Press Botol Otomatis/Manual
                    </h4>
                    <p class="text-sm text-gray-600 leading-relaxed text-justify">
                        Program pengolahan limbah sampah anorganik berbasis teknologi ramah lingkungan dengan pembuatan alat penekan (press) botol plastik otomatis/manual. Inovasi ini bertujuan mereduksi volume sampah botol plastik, mempermudah proses pengepakan limbah daur ulang, serta meningkatkan efisiensi sanitasi lingkungan hidup di Kelurahan Borong Rappoa.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-emerald-700 font-bold">
                    <span><i class="fas fa-leaf mr-1.5"></i>Lingkungan & Sanitasi</span>
                    <span class="bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">Solusi Berkelanjutan</span>
                </div>
            </div>

            <!-- Proker Kelompok 2: Digitalisasi UMKM Kopi -->
            <div class="bg-white border-2 border-amber-500/30 hover:border-amber-500 rounded-3xl p-6 sm:p-8 shadow-lg hover:shadow-2xl transition-all duration-300 relative overflow-hidden flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-bl-full pointer-events-none group-hover:scale-110 transition-transform"></div>
                <div>
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-600 to-yellow-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg flex-shrink-0">
                            <i class="fas fa-store"></i>
                        </div>
                        <div>
                            <span class="bg-amber-100 text-amber-800 text-xs font-black px-3 py-1 rounded-full border border-amber-200 uppercase tracking-wider">PROGRAM KELOMPOK 2</span>
                            <h3 class="text-xl sm:text-2xl font-black text-gray-900 mt-2 leading-tight">Digitalisasi UMKM Kopi</h3>
                        </div>
                    </div>
                    <h4 class="text-base font-bold text-amber-800 mb-3 leading-snug">
                        Digitalisasi Pemasaran UMKM Kopi Lokal Melalui Platform E-Commerce
                    </h4>
                    <p class="text-sm text-gray-600 leading-relaxed text-justify">
                        Program pengembangan ekonomi kreatif dan pendampingan pemasaran digital bagi para petani dan pelaku UMKM kopi lokal pegunungan Kindang Borong Rappoa. Meliputi pembuatan toko online di platform e-commerce nasional, pendaftaran Google Maps/Geotagging, pengemasan (packaging) yang menarik, dan edukasi strategi pemasaran digital secara berkelanjutan.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-amber-800 font-bold">
                    <span><i class="fas fa-mug-hot mr-1.5"></i>Ekonomi & UMKM Lokal</span>
                    <span class="bg-amber-50 px-3 py-1 rounded-lg border border-amber-100">Pemasaran Digital</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Informasi Anggota KKN 116 -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-[#1100bb] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-blue-100">
                <i class="fas fa-users"></i>
                Anggota Tim
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-3">Informasi Anggota KKN 116</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm sm:text-base">Daftar mahasiswa KKN-T Gelombang 116 Universitas Hasanuddin yang bertugas di Kelurahan Borong Rappoa</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            
            <!-- 1. KORDES -->
            <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-aos="fade-up">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <span class="text-xs font-extrabold text-[#1100bb] uppercase tracking-wider block">Koordinator Desa</span>
                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Fatahillah Al Fauzan Ngasa</h3>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-gray-600 pt-3 border-t border-gray-100">
                        <p><span class="font-semibold text-gray-500">NIM:</span> <span class="font-mono bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-xs">G041231003</span></p>
                        <p><span class="font-semibold text-gray-500">Prodi:</span> Teknik Pertanian</p>
                        <p><span class="font-semibold text-gray-500">Proker:</span> Pelatihan Pembuatan Pakan Ternak Berbasis Lokal (Silase)</p>
                    </div>
                </div>
            </div>

            <!-- 2. SEKRETARIS -->
            <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md">
                            <i class="fas fa-file-pen"></i>
                        </div>
                        <div>
                            <span class="text-xs font-extrabold text-blue-600 uppercase tracking-wider block">Sekretaris</span>
                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Andi Nur Najwa Masri</h3>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-gray-600 pt-3 border-t border-gray-100">
                        <p><span class="font-semibold text-gray-500">NIM:</span> <span class="font-mono bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-xs">G051231097</span></p>
                        <p><span class="font-semibold text-gray-500">Prodi:</span> Ilmu Tanah</p>
                        <p><span class="font-semibold text-gray-500">Proker:</span> Edukasi Kesehatan Tanah (Kualitas Tanah)</p>
                    </div>
                </div>
            </div>

            <!-- 3. BENDAHARA -->
            <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div>
                            <span class="text-xs font-extrabold text-emerald-600 uppercase tracking-wider block">Bendahara</span>
                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Mukrimah</h3>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-gray-600 pt-3 border-t border-gray-100">
                        <p><span class="font-semibold text-gray-500">NIM:</span> <span class="font-mono bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-xs">A031231083</span></p>
                        <p><span class="font-semibold text-gray-500">Prodi:</span> Akuntansi</p>
                        <p><span class="font-semibold text-gray-500">Proker:</span> Geotagging UMKM</p>
                    </div>
                </div>
            </div>

            <!-- 4. HUMAS -->
            <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div>
                            <span class="text-xs font-extrabold text-purple-600 uppercase tracking-wider block">Humas</span>
                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Nona</h3>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-gray-600 pt-3 border-t border-gray-100">
                        <p><span class="font-semibold text-gray-500">NIM:</span> <span class="font-mono bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-xs">B021231014</span></p>
                        <p><span class="font-semibold text-gray-500">Prodi:</span> Hukum Administrasi Negara</p>
                        <p><span class="font-semibold text-gray-500">Proker:</span> Saring Sebelum Sharing untuk Masa Depan Lebih Baik</p>
                    </div>
                </div>
            </div>

            <!-- 5. MEDIA INFORMASI (Rafly) -->
            <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="400">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <div>
                            <span class="text-xs font-extrabold text-amber-600 uppercase tracking-wider block">Media Informasi</span>
                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Rafly Prazaldi</h3>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-gray-600 pt-3 border-t border-gray-100">
                        <p><span class="font-semibold text-gray-500">NIM:</span> <span class="font-mono bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-xs">I011231368</span></p>
                        <p><span class="font-semibold text-gray-500">Prodi:</span> Peternakan</p>
                        <p><span class="font-semibold text-gray-500">Proker:</span> Penyuluhan & Pemberian Vitamin Pada Ternak</p>
                    </div>
                </div>
            </div>

            <!-- 6. MEDIA INFORMASI (Muslih) -->
            <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="500">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#1100bb] to-blue-700 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md">
                            <i class="fas fa-[#1100bb] fa-globe"></i>
                        </div>
                        <div>
                            <span class="text-xs font-extrabold text-[#1100bb] uppercase tracking-wider block">Media Informasi</span>
                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Muslih Khairu Alief Rahman</h3>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-gray-600 pt-3 border-t border-gray-100">
                        <p><span class="font-semibold text-gray-500">NIM:</span> <span class="font-mono bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-xs">H071231042</span></p>
                        <p><span class="font-semibold text-gray-500">Prodi:</span> Sistem Informasi</p>
                        <p><span class="font-semibold text-gray-500">Proker:</span> Pembuatan Website Kelurahan Borong Rappoa</p>
                    </div>
                </div>
            </div>

            <!-- 7. PERLENGKAPAN -->
            <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between sm:col-span-2 lg:col-span-1" data-aos="fade-up" data-aos-delay="600">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-rose-500 to-red-600 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md">
                            <i class="fas fa-boxes-packing"></i>
                        </div>
                        <div>
                            <span class="text-xs font-extrabold text-rose-600 uppercase tracking-wider block">Perlengkapan</span>
                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Padel Muhammad Suardi Patu</h3>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-gray-600 pt-3 border-t border-gray-100">
                        <p><span class="font-semibold text-gray-500">NIM:</span> <span class="font-mono bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-xs">D131231038</span></p>
                        <p><span class="font-semibold text-gray-500">Prodi:</span> Teknik Lingkungan</p>
                        <p><span class="font-semibold text-gray-500">Proker:</span> Optimalisasi Kebersihan Kelurahan Melalui Fasilitas Eko-Bin Modern</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Struktur Organisasi Organogram Tim KKN -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 lg:px-8 max-w-full overflow-hidden">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-[#1100bb] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-blue-100">
                <i class="fas fa-sitemap"></i>
                Bagan Tim KKN
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-4">Struktur Organisasi Tim KKN</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm sm:text-base">Hierarki organisasi Tim KKN-T Gelombang 116 Universitas Hasanuddin Kelurahan Borong Rappoa</p>
        </div>

        <div class="max-w-5xl mx-auto">
            <!-- Koordinator Desa -->
            <div class="flex justify-center mb-8" data-aos="fade-down">
                <div class="text-center relative">
                    <div class="bg-gradient-to-br from-white via-blue-50/50 to-indigo-50/30 border-2 border-[#1100bb] rounded-2xl p-6 shadow-xl min-w-[280px]">
                        <div class="w-16 h-16 bg-[#1100bb] text-white rounded-2xl mx-auto mb-3 flex items-center justify-center text-2xl shadow-md">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <span class="bg-[#1100bb] text-white px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider">KOORDINATOR DESA</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-2 mb-1">Fatahillah Al Fauzan Ngasa</h3>
                        <p class="text-xs text-gray-500 font-mono">G041231003 • Teknik Pertanian</p>
                    </div>
                </div>
            </div>

            <!-- Sekretaris & Bendahara -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-3xl mx-auto mb-8" data-aos="fade-up">
                <!-- Sekretaris -->
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 text-center shadow-md hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-2xl mx-auto mb-3 flex items-center justify-center text-xl font-bold">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">SEKRETARIS</span>
                    <h4 class="text-base font-bold text-gray-900 mt-1 mb-1">Andi Nur Najwa Masri</h4>
                    <p class="text-xs text-gray-500 font-mono">G051231097 • Ilmu Tanah</p>
                </div>

                <!-- Bendahara -->
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 text-center shadow-md hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-emerald-100 text-emerald-700 rounded-2xl mx-auto mb-3 flex items-center justify-center text-xl font-bold">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">BENDAHARA</span>
                    <h4 class="text-base font-bold text-gray-900 mt-1 mb-1">Mukrimah</h4>
                    <p class="text-xs text-gray-500 font-mono">A031231083 • Akuntansi</p>
                </div>
            </div>

            <!-- Divisi-Divisi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6" data-aos="fade-up">
                <!-- Humas -->
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 text-center shadow-md">
                    <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl mx-auto mb-3 flex items-center justify-center text-lg">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <span class="text-xs font-bold text-purple-600 uppercase tracking-wider">HUMAS</span>
                    <h4 class="text-sm font-bold text-gray-900 mt-1 mb-1">Nona</h4>
                    <p class="text-[11px] text-gray-500 font-mono">B021231014</p>
                    <p class="text-xs text-gray-600 mt-1">Hukum Admin Negara</p>
                </div>

                <!-- Media Informasi 1 -->
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 text-center shadow-md">
                    <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl mx-auto mb-3 flex items-center justify-center text-lg">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">MEDIA INFORMASI</span>
                    <h4 class="text-sm font-bold text-gray-900 mt-1 mb-1">Rafly Prazaldi</h4>
                    <p class="text-[11px] text-gray-500 font-mono">I011231368</p>
                    <p class="text-xs text-gray-600 mt-1">Peternakan</p>
                </div>

                <!-- Media Informasi 2 -->
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 text-center shadow-md">
                    <div class="w-12 h-12 bg-blue-100 text-[#1100bb] rounded-xl mx-auto mb-3 flex items-center justify-center text-lg">
                        <i class="fas fa-[#1100bb] fa-globe"></i>
                    </div>
                    <span class="text-xs font-bold text-[#1100bb] uppercase tracking-wider">MEDIA INFORMASI</span>
                    <h4 class="text-sm font-bold text-gray-900 mt-1 mb-1">Muslih Khairu Alief R.</h4>
                    <p class="text-[11px] text-gray-500 font-mono">H071231042</p>
                    <p class="text-xs text-gray-600 mt-1">Sistem Informasi</p>
                </div>

                <!-- Perlengkapan -->
                <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-2xl p-5 text-center shadow-md">
                    <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-xl mx-auto mb-3 flex items-center justify-center text-lg">
                        <i class="fas fa-boxes-packing"></i>
                    </div>
                    <span class="text-xs font-bold text-rose-600 uppercase tracking-wider">PERLENGKAPAN</span>
                    <h4 class="text-sm font-bold text-gray-900 mt-1 mb-1">Padel Muhammad S. P.</h4>
                    <p class="text-[11px] text-gray-500 font-mono">D131231038</p>
                    <p class="text-xs text-gray-600 mt-1">Teknik Lingkungan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Page Loader
    window.addEventListener('load', function() {
        const loader = document.getElementById('pageLoader');
        setTimeout(() => {
            loader.classList.add('hidden');
        }, 500);
    });
</script>
@endsection
