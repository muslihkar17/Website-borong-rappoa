<!-- ======================= FOOTER PREMIUM ======================= -->
<footer class="relative overflow-hidden">
    
    <!-- ========== WAVE DECORATION (Gelombang Halus & Realistis) ========== -->
    <div class="relative w-full overflow-hidden leading-[0]">
        <style>
            .waves {
                position: relative;
                width: 100%;
                height: 100px;
                margin-bottom: -1px; /* Mencegah garis putih tipis */
                min-height: 80px;
                max-height: 120px;
            }
            .parallax > use {
                animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
            }
            .parallax > use:nth-child(1) {
                animation-delay: -2s;
                animation-duration: 7s;
                fill: rgba(17, 24, 39, 0.3); /* gray-900 opacity 30% */
            }
            .parallax > use:nth-child(2) {
                animation-delay: -3s;
                animation-duration: 10s;
                fill: rgba(17, 24, 39, 0.5); /* gray-900 opacity 50% */
            }
            .parallax > use:nth-child(3) {
                animation-delay: -4s;
                animation-duration: 13s;
                fill: rgba(17, 24, 39, 0.7); /* gray-900 opacity 70% */
            }
            .parallax > use:nth-child(4) {
                animation-delay: -5s;
                animation-duration: 20s;
                fill: #111827; /* gray-900 Solid (Base color of footer) */
            }
            @keyframes move-forever {
                0% {
                    transform: translate3d(-90px,0,0);
                }
                100% { 
                    transform: translate3d(85px,0,0);
                }
            }
            @media (max-width: 768px) {
                .waves {
                    height: 60px;
                    min-height: 60px;
                }
            }
        </style>
        <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
        viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
                <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="parallax">
                <use xlink:href="#gentle-wave" x="48" y="0" />
                <use xlink:href="#gentle-wave" x="48" y="3" />
                <use xlink:href="#gentle-wave" x="48" y="5" />
                <use xlink:href="#gentle-wave" x="48" y="7" />
            </g>
        </svg>
    </div>

    <!-- ========== MAIN FOOTER CONTENT ========== -->
    <div class="bg-gray-900 pt-12 pb-8">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 mb-12">
                
                <!-- KOLOM 1: TENTANG DESA -->
                <div class="lg:col-span-1">
                    <div class="flex items-center space-x-4 mb-6">
                        @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Desa" class="w-16 h-16 object-contain drop-shadow-2xl">
                        @else
                        <div class="w-16 h-16 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-2xl flex items-center justify-center shadow-xl">
                            <i class="fas fa-landmark text-white text-2xl"></i>
                        </div>
                        @endif
                        <div>
                            <h4 class="text-xl font-black text-white uppercase tracking-wide">Kelurahan Borong Rappoa</h4>
                            <div class="flex items-center mt-1">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                <span class="text-green-400 text-xs font-semibold">Bersama Mewujudkan Kelurahan yang Maju dan Sejahtera</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        Media Informasi dan Pelayanan Digital Kelurahan Borong Rappoa, Kecamatan Kindang, Kabupaten Bulukumba. 
                    </p>
                    
                    <!-- Social Media -->
                    <div class="flex flex-wrap gap-2">
                        <a href="https://www.facebook.com/profile.php?id=61591490184320&mibextid=wwXIfr" target="_blank" class="group relative w-10 h-10 rounded-xl bg-gray-800 hover:bg-[#1877F2] flex items-center justify-center transition-all duration-300 overflow-hidden" title="Facebook Kelurahan">
                            <i class="fab fa-facebook-f text-gray-400 group-hover:text-white transition-colors relative z-10"></i>
                        </a>
                        <a href="https://www.instagram.com/desa_Borong Rappoa?igsh=MTM5Ymd1MGt0ZzMz" target="_blank" class="group relative w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-to-br hover:from-[#833AB4] hover:via-[#FD1D1D] hover:to-[#F77737] flex items-center justify-center transition-all duration-300" title="Instagram Kelurahan">
                            <i class="fab fa-instagram text-gray-400 group-hover:text-white transition-colors"></i>
                        </a>
                        <a href="https://wa.me/6285211428100?text=Halo%20Admin%20Kelurahan%20Borong%20Rappoa" target="_blank" class="group relative w-10 h-10 rounded-xl bg-gray-800 hover:bg-[#25D366] flex items-center justify-center transition-all duration-300" title="WhatsApp Kelurahan">
                            <i class="fab fa-whatsapp text-gray-400 group-hover:text-white transition-colors"></i>
                        </a>
                    </div>
                </div>

                <!-- KOLOM 2: NAVIGASI -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6 flex items-center">
                        <span class="w-8 h-8 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-lg flex items-center justify-center mr-3 shadow-lg">
                            <i class="fas fa-compass text-white text-sm"></i>
                        </span>
                        Navigasi
                    </h3>
                    <ul class="space-y-3">
                        @foreach([
                            ['route' => 'beranda', 'icon' => 'fa-home', 'label' => 'Beranda'],
                            ['route' => 'struktur-organisasi', 'icon' => 'fa-sitemap', 'label' => 'Struktur Organisasi'],
                            ['route' => 'berita', 'icon' => 'fa-newspaper', 'label' => 'Berita'],
                            ['route' => 'kkn-inovasi', 'icon' => 'fa-users', 'label' => 'KKN'],
                            ['route' => 'kontak', 'icon' => 'fa-phone-alt', 'label' => 'Kontak']
                        ] as $menu)
                        <li>
                            <a href="{{ route($menu['route']) }}" class="group flex items-center text-gray-400 hover:text-white transition-all duration-300">
                                <span class="w-8 h-8 rounded-lg bg-gray-800 group-hover:bg-[#1100bb] flex items-center justify-center mr-3 transition-all duration-300">
                                    <i class="fas {{ $menu['icon'] }} text-xs group-hover:text-white"></i>
                                </span>
                                <span class="group-hover:translate-x-1 transition-transform duration-300">{{ $menu['label'] }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- KOLOM 3: JAM LAYANAN & TAUTAN -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6 flex items-center">
                        <span class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-lg flex items-center justify-center mr-3 shadow-lg">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </span>
                        Jam Pelayanan
                    </h3>
                    
                    <!-- Schedule Card -->
                    <div class="bg-gray-800/70 backdrop-blur-sm rounded-2xl p-4 border border-gray-700/50 mb-6">
                        <ul class="space-y-3 text-sm">
                            <li class="flex justify-between items-center pb-3 border-b border-gray-700/50">
                                <span class="text-gray-400 flex items-center"><i class="far fa-calendar-alt mr-2 text-xs"></i>Senin - Jumat</span>
                                <span class="text-white font-bold bg-emerald-500/20 text-emerald-400 px-3 py-1 rounded-full text-xs">08:30 - 15:00</span>
                            </li>
                            <li class="flex justify-between items-center">
                                <span class="text-gray-400 flex items-center"><i class="far fa-calendar-alt mr-2 text-xs"></i>Sabtu - Minggu</span>
                                <span class="text-red-400 font-bold bg-red-500/20 px-3 py-1 rounded-full text-xs">LIBUR</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Tautan Instansi -->
                    <h4 class="text-white font-semibold text-sm mb-3 flex items-center">
                        <i class="fas fa-external-link-alt mr-2 text-yellow-500"></i> Tautan Instansi
                    </h4>
                    <div class="flex flex-wrap gap-2">
                        <a href="https://dev-portal.bulukumbakab.go.id/" target="_blank" class="px-3 py-1.5 bg-gray-800 hover:bg-[#1100bb] text-gray-400 hover:text-white text-xs rounded-lg transition-all duration-300 border border-gray-700 hover:border-[#1100bb]">Kab. Bulukumba</a>
                        <a href="https://sulselprov.go.id" target="_blank" class="px-3 py-1.5 bg-gray-800 hover:bg-[#1100bb] text-gray-400 hover:text-white text-xs rounded-lg transition-all duration-300 border border-gray-700 hover:border-[#1100bb]">Pemprov Sulsel</a>
                        <a href="https://kemendesa.go.id" target="_blank" class="px-3 py-1.5 bg-gray-800 hover:bg-[#1100bb] text-gray-400 hover:text-white text-xs rounded-lg transition-all duration-300 border border-gray-700 hover:border-[#1100bb]">Kemendesa</a>
                    </div>
                </div>

                <!-- KOLOM 4: KONTAK & PETA -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6 flex items-center">
                        <span class="w-8 h-8 bg-gradient-to-br from-amber-500 to-amber-700 rounded-lg flex items-center justify-center mr-3 shadow-lg">
                            <i class="fas fa-map-marker-alt text-white text-sm"></i>
                        </span>
                        Kantor Lurah
                    </h3>
                    
                    <ul class="space-y-4 mb-5">
                        <li class="flex items-start group">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center mr-3 flex-shrink-0 group-hover:bg-amber-500/20 transition-colors">
                                <i class="fas fa-location-dot text-amber-500 text-xs"></i>
                            </div>
                            <span class="text-gray-400 text-sm leading-relaxed group-hover:text-gray-300 transition-colors">Jalan Anoa No. 17, Borong Rappoa</span>
                        </li>
                        <li class="flex items-center group">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center mr-3 flex-shrink-0 group-hover:bg-blue-500/20 transition-colors">
                                <i class="fas fa-phone text-blue-500 text-xs"></i>
                            </div>
                            <a href="tel:085211428100" class="text-gray-400 hover:text-white transition text-sm">085211428100</a>
                        </li>
                        <li class="flex items-center group">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center mr-3 flex-shrink-0 group-hover:bg-red-500/20 transition-colors">
                                <i class="fas fa-envelope text-red-500 text-xs"></i>
                            </div>
                            <a href="mailto:borongrappoakelurahan@gmail.com" class="text-gray-400 hover:text-white transition text-sm truncate">borongrappoakelurahan@gmail.com</a>
                        </li>
                    </ul>

                    <!-- Peta & Petunjuk Arah Card (HTML Native tanpa iframe agar tidak pernah terblokir) -->
                    <div class="relative group rounded-2xl overflow-hidden shadow-xl ring-1 ring-gray-700 bg-gradient-to-br from-gray-800 via-gray-900 to-blue-950 p-5 text-center transition-all duration-300 hover:ring-[#1100bb]">
                        <!-- Decorative background grid pattern -->
                        <div class="absolute inset-0 bg-[radial-gradient(#3b82f6_1px,transparent_1px)] [background-size:16px_16px] opacity-20"></div>
                        
                        <div class="relative z-10 flex flex-col items-center justify-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-[#1100bb] to-blue-600 text-white rounded-xl flex items-center justify-center mb-3 shadow-lg group-hover:scale-110 transition-transform">
                                <i class="fas fa-map-marked-alt text-xl text-yellow-400"></i>
                            </div>
                            <h4 class="text-white font-bold text-sm mb-1">Peta & Petunjuk Arah</h4>
                            <p class="text-gray-400 text-xs mb-4">Kelurahan Borong Rappoa, Kindang, Bulukumba</p>
                            
                            <a href="https://maps.app.goo.gl/3WNVRBB9dXvhGWhh6?g_st=ic" target="_blank" class="inline-flex items-center bg-[#1100bb] hover:bg-blue-700 text-white px-4 py-2.5 rounded-full text-xs font-bold shadow-lg transition-all duration-300 transform hover:scale-105 border border-blue-400/30">
                                <i class="fas fa-directions mr-2 text-yellow-400"></i> Buka Petunjuk Arah Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTTOM BAR -->
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
                    <!-- Copyright -->
                    <div class="text-center lg:text-left">
                        <p class="text-gray-500 text-sm">
                            &copy; {{ date('Y') }} <span class="text-white font-semibold">Pemerintah Kelurahan Borong Rappoa</span>. All rights reserved.
                        </p>
                        <p class="text-gray-600 text-xs mt-1">Kecamatan Kindang, Kabupaten Bulukumba, Sulawesi Selatan</p>
                    </div>
                    
                    <!-- Credits Badge -->
                    <div class="flex items-center gap-4">
                        <div class="flex items-center bg-gradient-to-r from-gray-800 via-gray-900 to-blue-950 rounded-2xl px-4 py-2.5 border border-gray-700 shadow-lg">
                            <div class="w-10 h-10 bg-gradient-to-br from-[#1100bb] to-blue-600 rounded-xl flex items-center justify-center mr-3 shadow-inner flex-shrink-0">
                                <i class="fas fa-code text-white text-sm"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider leading-none">Developed by</p>
                                <p class="text-yellow-400 font-bold text-xs sm:text-sm tracking-wide mt-1">KKNT 116 UNHAS</p>
                                <p class="text-gray-400 text-[9px] font-medium tracking-normal mt-0.5 opacity-80">Muslih Khairu Alief Rahman</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- ======================= SCROLL TO TOP BUTTON ======================= -->
<button id="scroll-top" class="fixed bottom-6 right-6 w-14 h-14 bg-gradient-to-br from-[#1100bb] to-blue-700 text-white rounded-2xl shadow-2xl hidden items-center justify-center hover:scale-110 transition-all duration-300 z-50 group ring-4 ring-blue-500/20 hover:ring-blue-500/40">
    <i class="fas fa-chevron-up text-xl group-hover:-translate-y-1 transition-transform duration-300"></i>
</button>
