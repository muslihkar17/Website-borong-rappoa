<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-gray-50 overflow-x-hidden max-w-full">
    <nav id="navbar">
        <div class="container mx-auto px-4 lg:px-8">    
            <div class="flex justify-between items-center py-3 sm:py-4">
                <!-- Brand Logo & Name (Clickable to Beranda) -->
                <a href="{{ route('beranda') }}" class="flex items-center space-x-3 group cursor-pointer">
                    @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Kelurahan Borong Rappoa" class="w-12 h-12 sm:w-14 sm:h-14 object-contain group-hover:scale-105 transition-transform duration-300 drop-shadow-md">
                    @else
                    <div class="w-11 h-11 sm:w-13 sm:h-13 bg-white/10 backdrop-blur rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg group-hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-landmark"></i>
                    </div>
                    @endif
                    <div>
                        <h1 class="font-bold text-base sm:text-lg text-white leading-tight group-hover:text-yellow-300 transition-colors">Kelurahan Borong Rappoa</h1>
                        <p class="text-xs text-white/80">Kec. Kindang, Kab. Bulukumba</p>
                    </div>
                </a>
            
                <!-- Desktop Navigation Menu -->
                <div class="hidden lg:flex items-center space-x-1.5">
                    <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('struktur-organisasi') }}" class="nav-link {{ request()->routeIs('struktur-organisasi') ? 'active' : '' }}">Struktur Organisasi</a>
                    <a href="{{ route('berita') }}" class="nav-link {{ request()->routeIs('berita') || request()->routeIs('detail-berita') ? 'active' : '' }}">Berita</a>
                    <a href="{{ route('kkn-inovasi') }}" class="nav-link {{ request()->routeIs('kkn-inovasi') ? 'active' : '' }}">KKN</a>
                    <a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
                    
                    @if(session()->has('admin_authenticated'))
                    <div class="flex items-center space-x-2 ml-4 pl-4 border-l border-white/20">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 bg-white/10 hover:bg-white/20 text-white px-3 py-1.5 rounded-full text-xs font-semibold transition border border-white/20">
                            <i class="fas fa-user-shield text-yellow-300"></i>
                            <span>Dashboard</span>
                        </a>
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500/80 hover:bg-red-600 text-white p-1.5 rounded-full text-xs transition" title="Logout Admin">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden text-white hover:text-yellow-300 focus:outline-none p-2.5 rounded-xl bg-white/10 hover:bg-white/20 transition border border-white/10" aria-label="Toggle Navigation">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu Dropdown -->
            <div id="mobile-menu" class="hidden lg:hidden pt-2 pb-4 border-t border-white/10 mt-2 space-y-1">
                <a href="{{ route('beranda') }}" class="block px-4 py-2.5 rounded-xl font-semibold transition text-sm {{ request()->routeIs('beranda') ? 'bg-white text-[#1100bb] font-bold shadow-md' : 'text-white hover:bg-white/10' }}">
                    <i class="fas fa-home mr-2.5 opacity-80"></i>Beranda
                </a>
                <a href="{{ route('struktur-organisasi') }}" class="block px-4 py-2.5 rounded-xl font-semibold transition text-sm {{ request()->routeIs('struktur-organisasi') ? 'bg-white text-[#1100bb] font-bold shadow-md' : 'text-white hover:bg-white/10' }}">
                    <i class="fas fa-sitemap mr-2.5 opacity-80"></i>Struktur Organisasi
                </a>
                <a href="{{ route('berita') }}" class="block px-4 py-2.5 rounded-xl font-semibold transition text-sm {{ request()->routeIs('berita') || request()->routeIs('detail-berita') ? 'bg-white text-[#1100bb] font-bold shadow-md' : 'text-white hover:bg-white/10' }}">
                    <i class="fas fa-newspaper mr-2.5 opacity-80"></i>Berita
                </a>
                <a href="{{ route('kkn-inovasi') }}" class="block px-4 py-2.5 rounded-xl font-semibold transition text-sm {{ request()->routeIs('kkn-inovasi') ? 'bg-white text-[#1100bb] font-bold shadow-md' : 'text-white hover:bg-white/10' }}">
                    <i class="fas fa-graduation-cap mr-2.5 opacity-80"></i>KKN
                </a>
                <a href="{{ route('kontak') }}" class="block px-4 py-2.5 rounded-xl font-semibold transition text-sm {{ request()->routeIs('kontak') ? 'bg-white text-[#1100bb] font-bold shadow-md' : 'text-white hover:bg-white/10' }}">
                    <i class="fas fa-phone-alt mr-2.5 opacity-80"></i>Kontak
                </a>
                
                @if(session()->has('admin_authenticated'))
                <div class="mt-3 pt-3 border-t border-white/20 flex items-center justify-between px-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 text-yellow-300 font-bold text-sm">
                        <i class="fas fa-user-shield"></i>
                        <span>Dashboard Admin</span>
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-300 hover:text-red-100 text-xs font-semibold bg-red-600/50 px-3 py-1.5 rounded-lg border border-red-400/30">
                            <i class="fas fa-sign-out-alt mr-1"></i>Logout
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Scripts --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if(mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Mobile Dropdown Toggle - Tentang Desa
        const mobileDropdownBtn = document.getElementById('mobile-dropdown-btn');
        const mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
        const mobileDropdownIcon = document.getElementById('mobile-dropdown-icon');
        
        if(mobileDropdownBtn) {
            mobileDropdownBtn.addEventListener('click', () => {
                mobileDropdownMenu.classList.toggle('hidden');
                mobileDropdownIcon.classList.toggle('rotate-180');
            });
        }

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Scroll to top button
        const scrollTopBtn = document.getElementById('scroll-top');
        
        if(scrollTopBtn) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    scrollTopBtn.classList.remove('hidden');
                    scrollTopBtn.classList.add('flex');
                } else {
                    scrollTopBtn.classList.add('hidden');
                    scrollTopBtn.classList.remove('flex');
                }
            });

            scrollTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    </script>

    @yield('scripts')

</body>
</html>
