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
    
    .loader-text {
        color: #374151;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
        animation: pulse 1.5s ease-in-out infinite;
    }
    
    .loader-subtext {
        color: #6b7280;
        font-size: 16px;
        font-weight: 500;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    
    .loader-icon {
        font-size: 48px;
        margin-bottom: 20px;
        animation: bounce 1s ease-in-out infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
</style>
@endsection

@section('content')


<!-- Berita Desa -->
<section class="py-20 bg-gray-50 mt-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Berita & Informasi
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Berita terkini dan informasi kegiatan di Kelurahan Borong Rappoa
            </p>
        </div>

        @if(session('success'))
        <div class="max-w-4xl mx-auto mb-8" data-aos="fade-down">
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-xl shadow-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-400 mr-3 text-xl"></i>
                    <p class="text-sm text-green-700 font-semibold">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        @if(session()->has('admin_authenticated'))
        <!-- Admin: Tombol Tambah Berita -->
        <div class="mb-12 text-center" data-aos="fade-up">
            <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center px-8 py-4 bg-[#1100bb] hover:bg-blue-800 text-white font-bold rounded-xl transition shadow-xl transform hover:scale-105">
                <i class="fas fa-plus-circle mr-2 text-xl"></i>Tambah Berita Baru
            </a>
        </div>
        @endif

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" data-aos="fade-up">
            @forelse($berita as $index => $item)
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-gray-200 hover:border-[#1100bb]">
                <!-- Gambar Berita -->
                <div class="relative overflow-hidden h-56">
                    @if($item->gambar)
                        <img 
                            src="{{ asset('storage/berita/' . $item->gambar) }}" 
                            alt="{{ $item->judul }}" 
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-110"
                            loading="lazy"
                            decoding="async">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-400 via-gray-500 to-gray-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-6xl opacity-50"></i>
                        </div>
                    @endif
                    
                    <!-- Kategori Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="inline-block px-4 py-2 bg-white bg-opacity-95 backdrop-blur-sm text-gray-800 rounded-full text-xs font-bold shadow-lg border border-gray-200">
                            <i class="fas fa-tag mr-1"></i>{{ $item->kategori }}
                        </span>
                    </div>
                    
                    <!-- Tanggal Badge - Prioritaskan Tanggal Kegiatan -->
                    <div class="absolute bottom-4 right-4 bg-[#1100bb] text-white rounded-xl px-3 py-2 shadow-xl border-2 border-[#0d0088]">
                        <div class="text-center">
                            @php
                                // Prioritaskan tanggal_kegiatan jika ada
                                if($item->tanggal_kegiatan) {
                                    $tanggalDisplay = \Carbon\Carbon::parse($item->tanggal_kegiatan);
                                    $isKegiatan = true;
                                } else {
                                    $tanggalDisplay = $item->tanggal;
                                    $isKegiatan = false;
                                }
                            @endphp
                            @if($isKegiatan)
                            <div class="text-[8px] font-semibold uppercase tracking-wider opacity-90 mb-0.5">Kegiatan</div>
                            @endif
                            <div class="text-2xl font-bold leading-none">{{ $tanggalDisplay->format('d') }}</div>
                            <div class="text-xs font-semibold uppercase">{{ $tanggalDisplay->format('M') }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Konten Card -->
                <div class="p-6">
                    <!-- Judul -->
                    <h3 class="text-xl font-bold text-gray-800 mb-3 leading-tight hover:text-gray-600 transition line-clamp-2">
                        {{ $item->judul }}
                    </h3>
                    
                    <!-- Ringkasan -->
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm line-clamp-3">
                        {{ $item->ringkasan }}
                    </p>
                    
                    <!-- Meta Info -->
                    <!--<div class="flex flex-wrap items-center text-xs text-gray-500 mb-4 gap-2">-->
                        <!--<span class="flex items-center bg-gray-100 px-2 py-1 rounded-full">-->
                        <!--    <i class="far fa-calendar mr-1 text-gray-400"></i>-->
                        <!--    {{ $item->tanggal->format('d M Y') }}-->
                        <!--</span>-->
                        <!--@if($item->tanggal_kegiatan)-->
                    <!--    <span class="flex items-center bg-[#1100bb] text-white px-2 py-1 rounded-full font-semibold">-->
                    <!--        <i class="fas fa-calendar-check mr-1"></i>-->
                    <!--        {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}-->
                    <!--    </span>-->
                    <!--    @endif-->
                    <!--</div>-->
                    
                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('detail-berita', $item->id) }}" class="inline-flex items-center text-[#1100bb] font-semibold hover:text-blue-800 transition group border-b-2 border-transparent hover:border-[#1100bb]">
                            Baca Selengkapnya 
                            <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition"></i>
                        </a>
                        
                        @if(session()->has('admin_authenticated'))
                        <!-- Admin: Tombol Edit & Delete -->
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.berita.edit', $item->id) }}" class="w-9 h-9 bg-blue-100 hover:bg-blue-200 rounded-lg flex items-center justify-center text-[#1100bb] transition transform hover:scale-110 border border-blue-200" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.berita.delete', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 bg-red-100 hover:bg-red-200 rounded-lg flex items-center justify-center text-red-600 transition transform hover:scale-110 border border-red-200" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-16">
                <div class="text-gray-400 mb-4"><i class="fas fa-newspaper text-6xl"></i></div>
                <h3 class="text-xl font-bold text-gray-600 mb-2">Belum Ada Berita</h3>
                <p class="text-gray-500">Berita akan dipublikasikan di sini.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($berita->hasPages())
        <div class="mt-12" data-aos="fade-up">
            <div class="flex justify-center">
                <nav class="flex items-center space-x-2">
                    {{-- Previous Page Link --}}
                    @if($berita->onFirstPage())
                        <span class="px-4 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                        </span>
                    @else
                        <a href="{{ $berita->previousPageUrl() }}" class="px-4 py-2 bg-white border-2 border-gray-200 text-gray-700 rounded-lg hover:border-[#1100bb] hover:text-[#1100bb] transition">
                            <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                        </a>
                    @endif
                    
                    {{-- Page Numbers --}}
                    <div class="flex items-center space-x-1">
                        @foreach($berita->getUrlRange(1, $berita->lastPage()) as $page => $url)
                            @if($page == $berita->currentPage())
                                <span class="w-10 h-10 flex items-center justify-center bg-[#1100bb] text-white rounded-lg font-bold">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center bg-white border-2 border-gray-200 text-gray-700 rounded-lg hover:border-[#1100bb] hover:text-[#1100bb] transition font-medium">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                    
                    {{-- Next Page Link --}}
                    @if($berita->hasMorePages())
                        <a href="{{ $berita->nextPageUrl() }}" class="px-4 py-2 bg-white border-2 border-gray-200 text-gray-700 rounded-lg hover:border-[#1100bb] hover:text-[#1100bb] transition">
                            Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    @else
                        <span class="px-4 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                            Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                        </span>
                    @endif
                </nav>
            </div>
            <div class="text-center mt-4 text-gray-500 text-sm">
                Menampilkan {{ $berita->firstItem() ?? 0 }} - {{ $berita->lastItem() ?? 0 }} dari {{ $berita->total() }} berita
            </div>
        </div>
        @endif
    </div>
</section>

<script>
    // Hide page loader setelah halaman selesai dimuat
    window.addEventListener('load', function() {
        const loader = document.getElementById('pageLoader');
        setTimeout(() => {
            loader.classList.add('hidden');
        }, 500); // Delay 500ms untuk effect yang lebih smooth
    });
</script>
@endsection
