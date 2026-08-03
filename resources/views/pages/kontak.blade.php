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
        border-top-color: #667eea;
        border-right-color: #667eea;
        border-bottom-color: rgba(102,126,234,0.3);
        animation-duration: 1.2s;
    }
    .page-spinner-ring:nth-child(2) {
        top: 15px;
        left: 15px;
        right: 15px;
        bottom: 15px;
        border-top-color: #764ba2;
        border-right-color: #764ba2;
        border-bottom-color: rgba(118,75,162,0.3);
        animation-duration: 1.6s;
        animation-direction: reverse;
    }
    .page-spinner-ring:nth-child(3) {
        top: 30px;
        left: 30px;
        right: 30px;
        bottom: 30px;
        border-top-color: #a78bfa;
        border-right-color: #a78bfa;
        border-bottom-color: rgba(167,139,250,0.3);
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


<!-- Kontak Section -->
<section class="py-20 bg-gray-50 mt-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Hubungi Kami
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Jangan ragu untuk menghubungi kami untuk informasi lebih lanjut atau pertanyaan
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto mb-12">
            <!-- Alamat -->
            <div class="bg-white border-2 border-[#1100bb] rounded-xl p-8 text-center hover:shadow-lg transition" data-aos="fade-up">
                <div class="w-16 h-16 bg-[#1100bb] rounded-full flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Alamat</h3>
                <p class="text-gray-600 leading-relaxed">
                    {{ $desa['alamat'] }}<br>
                    Kode Pos: {{ $desa['kodepos'] }}
                </p>
            </div>

            <!-- Telepon -->
            <div class="bg-white border-2 border-[#1100bb] rounded-xl p-8 text-center hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-[#1100bb] rounded-full flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Telepon</h3>
                <p class="text-gray-600 leading-relaxed">
                    <a href="tel:085211428100" class="hover:text-[#1100bb] transition">085211428100</a>
                </p>
            </div>
            
            <!-- Email -->
            <div class="bg-white border-2 border-[#1100bb] rounded-xl p-8 text-center hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-[#1100bb] rounded-full flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Email</h3>
                <p class="text-gray-600 leading-relaxed break-all">
                    <a href="mailto:borongrappoakelurahan@gmail.com" class="hover:text-[#1100bb] transition">borongrappoakelurahan@gmail.com</a>
                </p>
            </div>
        </div>

        <!-- Media Sosial -->
        <div class="text-center" data-aos="fade-up">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Ikuti Kami di Media Sosial</h3>
            <div class="flex justify-center space-x-6">
                <a href="{{ $sosial_media['facebook'] ?? 'https://www.facebook.com/profile.php?id=61591490184320&mibextid=wwXIfr' }}" target="_blank" class="w-14 h-14 bg-white border-2 border-[#1100bb] hover:bg-[#1100bb] rounded-full flex items-center justify-center text-xl text-[#1100bb] hover:text-white transition shadow-md hover:shadow-lg" title="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="{{ $sosial_media['instagram'] ?? 'https://www.instagram.com/desa_Borong Rappoa?igsh=MTM5Ymd1MGt0ZzMz' }}" target="_blank" class="w-14 h-14 bg-white border-2 border-[#1100bb] hover:bg-[#1100bb] rounded-full flex items-center justify-center text-xl text-[#1100bb] hover:text-white transition shadow-md hover:shadow-lg" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="{{ $sosial_media['whatsapp'] ?? 'https://wa.me/6285211428100' }}" target="_blank" class="w-14 h-14 bg-white border-2 border-[#1100bb] hover:bg-[#1100bb] rounded-full flex items-center justify-center text-xl text-[#1100bb] hover:text-white transition shadow-md hover:shadow-lg" title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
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
