@extends('layouts.app')

@php
    // Build absolute image URL for Open Graph (WhatsApp, Facebook, etc)
    $hasImage = isset($berita['gambar']) && !empty($berita['gambar']);
    
    if ($hasImage) {
        // Generate absolute URL with https for social media crawlers
        $baseUrl = rtrim(config('app.url'), '/');
        // Force https for production
        if (app()->environment('production') || str_contains($baseUrl, 'hostinger') || str_contains($baseUrl, '.com')) {
            $baseUrl = str_replace('http://', 'https://', $baseUrl);
        }
        $ogImageUrl = $baseUrl . '/storage/berita/' . $berita['gambar'];
    } else {
        $baseUrl = rtrim(config('app.url'), '/');
        if (app()->environment('production') || str_contains($baseUrl, 'hostinger') || str_contains($baseUrl, '.com')) {
            $baseUrl = str_replace('http://', 'https://', $baseUrl);
        }
        $ogImageUrl = $baseUrl . '/images/og-image.jpg';
    }

    // Detect MIME type
    $ext = $hasImage ? strtolower(pathinfo($berita['gambar'], PATHINFO_EXTENSION)) : 'jpg';
    $mimeTypes = ['png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
    $mimeType = $mimeTypes[$ext] ?? 'image/jpeg';
@endphp

@section('meta_description', Str::limit(strip_tags($berita['ringkasan']), 160))
@section('og_title', $berita['judul'] . ' - Berita Kelurahan Borong Rappoa')
@section('og_description', Str::limit(strip_tags($berita['ringkasan']), 200))
@section('og_type', 'article')
@section('og_image', $ogImageUrl)
@section('og_image_type', $mimeType)
@section('og_image_width', '1200')
@section('og_image_height', '630')

@section('head')
<style>
    /* Full Page Loading Spinner untuk Detail Berita */
    #detailPageLoader {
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
        transition: opacity 0.6s ease, visibility 0.6s ease;
    }
    
    #detailPageLoader.hidden {
        opacity: 0;
        visibility: hidden;
    }
    
    .detail-loader-content {
        text-align: center;
    }
    
    .detail-page-spinner {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 30px;
    }
    
    .detail-page-spinner-ring {
        position: absolute;
        border: 6px solid transparent;
        border-radius: 50%;
        animation: spinDetailPage 1.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
    }
    
    .detail-page-spinner-ring:nth-child(1) {
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-top-color: #667eea;
        border-right-color: #667eea;
        border-bottom-color: rgba(102,126,234,0.3);
        animation-duration: 1s;
    }
    
    .detail-page-spinner-ring:nth-child(2) {
        top: 18px;
        left: 18px;
        right: 18px;
        bottom: 18px;
        border-top-color: #764ba2;
        border-right-color: #764ba2;
        border-bottom-color: rgba(118,75,162,0.3);
        animation-duration: 1.4s;
        animation-direction: reverse;
    }
    
    .detail-page-spinner-ring:nth-child(3) {
        top: 36px;
        left: 36px;
        right: 36px;
        bottom: 36px;
        border-top-color: #a78bfa;
        border-right-color: #a78bfa;
        border-bottom-color: rgba(167,139,250,0.3);
        animation-duration: 1.8s;
    }
    
    @keyframes spinDetailPage {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .detail-loader-text {
        color: #374151;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 12px;
        animation: detailPulse 1.5s ease-in-out infinite;
    }
    
    .detail-loader-subtext {
        color: #6b7280;
        font-size: 18px;
        font-weight: 500;
    }
    
    @keyframes detailPulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    
    .detail-loader-icon {
        font-size: 56px;
        margin-bottom: 24px;
        animation: detailBounce 1s ease-in-out infinite;
    }
    
    @keyframes detailBounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }
    
    /* TinyMCE Content Styling - Preserve formatting from editor */
    .berita-content {
        line-height: 1.8;
        color: #374151;
    }
    
    .berita-content p {
        margin-bottom: 1.25rem;
        text-align: justify;
    }
    
    .berita-content h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
        color: #1f2937;
    }
    
    .berita-content h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-top: 1.75rem;
        margin-bottom: 0.875rem;
        color: #1f2937;
    }
    
    .berita-content h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
        color: #1f2937;
    }
    
    .berita-content h4 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-top: 1.25rem;
        margin-bottom: 0.625rem;
        color: #374151;
    }
    
    .berita-content ul, .berita-content ol {
        margin-left: 1.5rem;
        margin-bottom: 1.25rem;
        padding-left: 1rem;
    }
    
    .berita-content ul {
        list-style-type: disc;
    }
    
    .berita-content ol {
        list-style-type: decimal;
    }
    
    .berita-content li {
        margin-bottom: 0.5rem;
        line-height: 1.7;
    }
    
    .berita-content strong, .berita-content b {
        font-weight: 700;
        color: #1f2937;
    }
    
    .berita-content em, .berita-content i {
        font-style: italic;
    }
    
    .berita-content u {
        text-decoration: underline;
    }
    
    .berita-content a {
        color: #1100bb;
        text-decoration: underline;
        transition: color 0.2s;
    }
    
    .berita-content a:hover {
        color: #0d0088;
    }
    
    .berita-content blockquote {
        border-left: 4px solid #1100bb;
        padding-left: 1.25rem;
        margin: 1.5rem 0;
        font-style: italic;
        background-color: #f9fafb;
        padding: 1rem 1.25rem;
        border-radius: 0 0.5rem 0.5rem 0;
    }
    
    .berita-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.5rem 0;
    }
    
    .berita-content table th,
    .berita-content table td {
        border: 1px solid #d1d5db;
        padding: 0.75rem;
        text-align: left;
    }
    
    .berita-content table th {
        background-color: #f3f4f6;
        font-weight: 600;
    }
    
    .berita-content img {
        max-width: 100%;
        height: auto;
        border-radius: 0.5rem;
        margin: 1rem 0;
    }
    
    .berita-content pre {
        background-color: #1f2937;
        color: #f9fafb;
        padding: 1rem;
        border-radius: 0.5rem;
        overflow-x: auto;
        margin: 1rem 0;
    }
    
    .berita-content code {
        background-color: #f3f4f6;
        padding: 0.125rem 0.375rem;
        border-radius: 0.25rem;
        font-family: monospace;
        font-size: 0.875rem;
    }
    
    .berita-content hr {
        border: none;
        border-top: 2px solid #e5e7eb;
        margin: 2rem 0;
    }
    
    /* Text alignment from TinyMCE */
    .berita-content [style*="text-align: center"],
    .berita-content .text-center {
        text-align: center !important;
    }
    
    .berita-content [style*="text-align: right"],
    .berita-content .text-right {
        text-align: right !important;
    }
    
    .berita-content [style*="text-align: justify"],
    .berita-content .text-justify {
        text-align: justify !important;
    }
    
    .berita-content [style*="text-align: left"],
    .berita-content .text-left {
        text-align: left !important;
    }
    
    /* Line clamp utility for recent posts */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Recent posts hover effect */
    .recent-post-card:hover {
        transform: translateY(-4px);
    }
</style>
<!-- Open Graph Meta Tags untuk Sharing -->
<meta property="og:title" content="{{ $berita['judul'] }} - Kelurahan Borong Rappoa" />
<meta property="og:description" content="{{ $berita['ringkasan'] }}" />
<meta property="og:type" content="article" />
<meta property="og:url" content="{{ url()->current() }}" />
@if(isset($berita['gambar']) && $berita['gambar'])
<meta property="og:image" content="{{ asset('storage/berita/' . $berita['gambar']) }}" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
@else
<meta property="og:image" content="{{ asset('images/logo.png') }}" />
@endif
<meta property="og:site_name" content="Kelurahan Borong Rappoa" />

<!-- Twitter Card Meta Tags -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $berita['judul'] }}" />
<meta name="twitter:description" content="{{ $berita['ringkasan'] }}" />
@if(isset($berita['gambar']) && $berita['gambar'])
<meta name="twitter:image" content="{{ asset('storage/berita/' . $berita['gambar']) }}" />
@endif
@endsection

@section('content')


<!-- Detail Berita -->
<section class="py-20 bg-gray-50 mt-20">
    <div class="container mx-auto px-4 lg:px-8">
        <!-- Breadcrumb -->
        <div class="mb-8" data-aos="fade-down">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('beranda') }}" class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-home mr-2"></i>Beranda
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('berita') }}" class="text-gray-600 hover:text-gray-900">Berita</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-500">Detail Berita</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Main Layout: Content + Sidebar -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Main Content Area -->
            <div class="w-full lg:w-2/3 xl:w-3/4">
                <!-- Header Berita -->
                <div class="bg-white border-2 border-gray-300 rounded-xl p-4 sm:p-6 md:p-8 shadow-md mb-8" data-aos="fade-up">
                <div class="mb-4">
                    <span class="inline-block px-4 py-2 bg-[#1100bb]/10 border border-[#1100bb]/30 text-[#1100bb] rounded-lg text-sm font-bold">
                        {{ $berita['kategori'] }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-4 leading-tight">{{ $berita['judul'] }}</h1>
                <div class="flex flex-wrap items-center text-gray-600 text-sm gap-3 sm:gap-4 pb-4 border-b border-gray-200">
                <!--    <div class="flex items-center gap-2">-->
                <!--        <i class="far fa-calendar text-[#1100bb]"></i>-->
                <!--        <span>Dipublikasikan: {{ isset($berita['tanggal']) ? $berita['tanggal'] : \Carbon\Carbon::now()->format('d M Y') }}</span>-->
                <!--    </div>-->
                    @if(isset($berita['tanggal_kegiatan']) && $berita['tanggal_kegiatan'])
                    <div class="flex items-center gap-2 px-3 py-1 bg-[#1100bb]/10 rounded-full">
                        <i class="fas fa-calendar-day text-[#1100bb]"></i>
                        <span class="font-semibold text-[#1100bb]">Kegiatan: {{ \Carbon\Carbon::parse($berita['tanggal_kegiatan'])->format('d M Y') }}</span>
                    </div>
                    @endif
                    <div class="flex items-center gap-2">
                        <i class="far fa-user text-[#1100bb]"></i>
                        <span>Admin Desa</span>
                    </div>
                </div>
            </div>

            <!-- Konten Berita -->
            <div class="bg-white border-2 border-gray-300 rounded-xl p-4 sm:p-6 md:p-8 shadow-md" data-aos="fade-up">
                <!-- Gambar Berita (Responsive) -->
                @if(isset($berita['gambar']) && $berita['gambar'])
                <div class="mb-8 rounded-lg overflow-hidden">
                    <img 
                        src="{{ asset('storage/berita/' . $berita['gambar']) }}" 
                        alt="{{ $berita['judul'] }}" 
                        class="w-full h-auto max-h-[500px] object-contain sm:object-cover rounded-lg border-2 border-gray-300 shadow-lg"
                        loading="lazy"
                        decoding="async">
                </div>
                @endif

                <!-- Isi Berita -->
                <div class="prose prose-lg max-w-none text-gray-700">
                    <!--<p class="text-lg leading-relaxed mb-6 font-medium text-gray-800">-->
                    <!--    {{ $berita['ringkasan'] }}-->
                    <!--</p>-->
                    
                    <!-- Konten dari TinyMCE -->
                    <div class="berita-content leading-relaxed">
                        {!! $berita['konten'] !!}
                    </div>
                </div>

                <!-- Share & Back -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <!-- Mobile: Stack layout -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <a href="{{ route('berita') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-white border-2 border-gray-400 text-gray-700 rounded-lg font-semibold hover:bg-gray-100 transition">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Berita
                        </a>
                        
                        <!-- Share Buttons -->
                        <div class="flex flex-col sm:flex-row items-center gap-3">
                            <span class="text-gray-600 font-semibold text-sm sm:text-base">Bagikan:</span>
                            <div class="flex items-center space-x-2 sm:space-x-3">
                                <!-- Facebook Share -->
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="w-10 h-10 sm:w-11 sm:h-11 bg-white border-2 border-gray-300 hover:border-[#1877F2] hover:bg-[#1877F2] rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all duration-300 group"
                                   title="Bagikan ke Facebook">
                                    <i class="fab fa-facebook-f text-lg"></i>
                                </a>
                                
                                <!-- WhatsApp Share -->
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($berita['judul'] . ' - ' . url()->current()) }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="w-10 h-10 sm:w-11 sm:h-11 bg-white border-2 border-gray-300 hover:border-[#25D366] hover:bg-[#25D366] rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all duration-300 group"
                                   title="Bagikan ke WhatsApp">
                                    <i class="fab fa-whatsapp text-lg"></i>
                                </a>
                                
                                <!-- Instagram Story Share (Copy Link) -->
                                <button onclick="copyToClipboard('{{ url()->current() }}')" 
                                   class="w-10 h-10 sm:w-11 sm:h-11 bg-white border-2 border-gray-300 hover:border-[#E4405F] hover:bg-gradient-to-tr hover:from-[#FCAF45] hover:via-[#E4405F] hover:to-[#833AB4] rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all duration-300 group"
                                   title="Salin link untuk Instagram">
                                    <i class="fab fa-instagram text-lg"></i>
                                </button>
                                
                                <!-- Copy Link -->
                                <button onclick="copyToClipboard('{{ url()->current() }}')" 
                                   class="w-10 h-10 sm:w-11 sm:h-11 bg-white border-2 border-gray-300 hover:border-gray-600 hover:bg-gray-600 rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all duration-300 group"
                                   title="Salin Link">
                                    <i class="fas fa-link text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Toast Notification for Copy -->
                    <div id="copyToast" class="fixed bottom-4 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg opacity-0 invisible transition-all duration-300 z-50">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span>Link berhasil disalin!</span>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- End Main Content Area -->
            
            <!-- Sidebar: Recent Posts (Desktop: Right Side, Mobile: Below) -->
            @if(isset($recentPosts) && $recentPosts->count() > 0)
            <div class="w-full lg:w-1/3 xl:w-1/4" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white border-2 border-gray-300 rounded-xl p-5 md:p-6 shadow-md lg:sticky lg:top-28">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg md:text-xl font-bold text-gray-800">
                            <i class="fas fa-newspaper text-[#1100bb] mr-2"></i>Berita Terbaru
                        </h3>
                        <a href="{{ route('berita') }}" class="text-[#1100bb] hover:text-[#0d0088] font-semibold text-xs flex items-center gap-1 transition lg:hidden">
                            Semua <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                    
                    <!-- Vertical Stack for Sidebar -->
                    <div class="space-y-4">
                        @foreach($recentPosts as $post)
                        <a href="{{ route('detail-berita', $post->id) }}" class="group block">
                            <div class="flex gap-3 p-2 rounded-lg hover:bg-gray-50 transition-all duration-300">
                                <!-- Thumbnail -->
                                <div class="w-20 h-16 flex-shrink-0 rounded-lg overflow-hidden bg-gray-200">
                                    @if($post->gambar)
                                    <img 
                                        src="{{ asset('storage/berita/' . $post->gambar) }}" 
                                        alt="{{ $post->judul }}" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        loading="lazy"
                                    >
                                    @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                        <i class="fas fa-image text-lg text-gray-400"></i>
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <span class="inline-block px-2 py-0.5 bg-[#1100bb]/10 text-[#1100bb] text-[10px] font-semibold rounded mb-1">
                                        {{ $post->kategori }}
                                    </span>
                                    <h4 class="font-semibold text-gray-800 text-sm line-clamp-2 group-hover:text-[#1100bb] transition-colors leading-tight">
                                        {{ Str::limit($post->judul, 50) }}
                                    </h4>
                                    <div class="flex items-center text-[10px] text-gray-500 mt-1">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $post->created_at->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    
                    <!-- View All Button -->
                    <a href="{{ route('berita') }}" class="mt-5 block w-full text-center py-2.5 bg-[#1100bb]/10 hover:bg-[#1100bb] text-[#1100bb] hover:text-white font-semibold text-sm rounded-lg transition-all duration-300">
                        <i class="fas fa-newspaper mr-2"></i>Lihat Semua Berita
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<script>
    // Hide page loader setelah halaman selesai dimuat
    window.addEventListener('load', function() {
        const loader = document.getElementById('detailPageLoader');
        setTimeout(() => {
            loader.classList.add('hidden');
        }, 600); // Delay 600ms untuk effect yang lebih smooth
    });
    
    // Copy to Clipboard Function
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function() {
                showCopyToast();
            }).catch(function(err) {
                fallbackCopyTextToClipboard(text);
            });
        } else {
            fallbackCopyTextToClipboard(text);
        }
    }
    
    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.top = "0";
        textArea.style.left = "0";
        textArea.style.position = "fixed";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            showCopyToast();
        } catch (err) {
            alert('Gagal menyalin link. Silakan salin manual: ' + text);
        }
        document.body.removeChild(textArea);
    }
    
    function showCopyToast() {
        const toast = document.getElementById('copyToast');
        toast.classList.remove('opacity-0', 'invisible');
        toast.classList.add('opacity-100', 'visible');
        
        setTimeout(() => {
            toast.classList.remove('opacity-100', 'visible');
            toast.classList.add('opacity-0', 'invisible');
        }, 2500);
    }
</script>
@endsection