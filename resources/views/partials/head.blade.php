<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">

<!-- DNS Prefetch & Preconnect untuk optimasi loading -->
<link rel="dns-prefetch" href="//fonts.googleapis.com">
<link rel="dns-prefetch" href="//fonts.gstatic.com">
<link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
<link rel="dns-prefetch" href="//cdn.tailwindcss.com">
<link rel="dns-prefetch" href="//unpkg.com">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

<!-- SEO Meta Tags -->
@hasSection('meta_description')
<meta name="description" content="@yield('meta_description')">
@else
<meta name="description" content="Portal Resmi Kelurahan Borong Rappoa, Kecamatan Kindang, Kabupaten Bulukumba, Sulawesi Selatan. Informasi lengkap profil kelurahan, potensi, UMKM, dan layanan masyarakat.">
@endif
<meta name="keywords" content="Kelurahan Borong Rappoa, Kindang, Bulukumba, Sulawesi Selatan, Profil Kelurahan, Pemerintah Kelurahan">
<meta name="author" content="Pemerintah Kelurahan Borong Rappoa">
<meta name="robots" content="index, follow">

<!-- Open Graph Meta Tags -->
@hasSection('og_title')
<meta property="og:title" content="@yield('og_title')">
@else
<meta property="og:title" content="Portal Resmi Kelurahan Borong Rappoa - Kec. Kindang, Kab. Bulukumba">
@endif

@hasSection('og_description')
<meta property="og:description" content="@yield('og_description')">
@else
<meta property="og:description" content="Website resmi Kelurahan Borong Rappoa, Kecamatan Kindang, Kabupaten Bulukumba">
@endif

@hasSection('og_type')
<meta property="og:type" content="@yield('og_type')">
@else
<meta property="og:type" content="website">
@endif

<meta property="og:url" content="{{ url()->current() }}">

@hasSection('og_image')
<meta property="og:image" content="@yield('og_image')">
<meta property="og:image:secure_url" content="@yield('og_image')">
<meta property="og:image:type" content="@yield('og_image_type', 'image/jpeg')">
@hasSection('og_image_width')
<meta property="og:image:width" content="@yield('og_image_width')">
<meta property="og:image:height" content="@yield('og_image_height')">
@endif
@else
<meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
<meta property="og:image:secure_url" content="{{ asset('images/og-image.jpg') }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@endif
<meta property="og:image:alt" content="@yield('og_title', 'Kelurahan Borong Rappoa')">
<meta property="og:site_name" content="Kelurahan Borong Rappoa">
<meta property="og:locale" content="id_ID">

<!-- Twitter Card Meta Tags -->
<meta name="twitter:card" content="summary_large_image">
@hasSection('og_title')
<meta name="twitter:title" content="@yield('og_title')">
@else
<meta name="twitter:title" content="Portal Resmi kelurahan Borong Rappoa">
@endif
@hasSection('og_description')
<meta name="twitter:description" content="@yield('og_description')">
@else
<meta name="twitter:description" content="Website resmi kelurahan Borong Rappoa">
@endif
@hasSection('og_image')
<meta name="twitter:image" content="@yield('og_image')">
@else
<meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">
@endif

<!-- Additional Meta Tags from Child Pages -->
@yield('head')

<!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

<title>Portal Resmi Kelurahan Borong Rappoa - Kec. Kindang, Kab. Bulukumba, Sulawesi Selatan</title>

<!-- Preload LCP Image untuk First Contentful Paint yang lebih cepat -->
@if(isset($heroSliders) && $heroSliders->first())
<link rel="preload" as="image" href="{{ asset($heroSliders->first()->image_path) }}" fetchpriority="high">
@endif

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Google Fonts -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- AOS Animation CSS -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

<script>
    // Instant Page Loader Dismiss
    function dismissLoaders() {
        document.querySelectorAll('#pageLoader, #detailPageLoader').forEach(loader => {
            loader.classList.add('hidden');
        });
    }
    document.addEventListener('DOMContentLoaded', dismissLoaders);
    setTimeout(dismissLoaders, 300);
</script>

<style>
    body {
        font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
        overflow-x: hidden;
        max-width: 100vw;
    }
    
    html {
        scroll-behavior: smooth;
        overflow-x: hidden;
        scroll-padding-top: 100px;
    }
    
    /* Prevent horizontal overflow globally */
    *, *::before, *::after {
        max-width: 100%;
    }
    
    img {
        max-width: 100%;
        height: auto;
    }
    
    .gradient-primary {
        background: linear-gradient(135deg, #1100bb 0%, #3b82f6 100%);
    }
    
    .gradient-secondary {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .gradient-success {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .hero-gradient {
        background: linear-gradient(to right, rgba(0,0,0,0.75), rgba(0,0,0,0.4)), 
                    url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1920&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    
    .card-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card-hover:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }
    
    .section-title::after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #1100bb 0%, #3b82f6 100%);
        margin: 1rem auto 0;
        border-radius: 2px;
    }
    
    /* ========================================
       NAVBAR DESIGN - GLASSMORPHISM RESPONSIVE THEME
       ======================================== */
    
    #navbar {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        background: rgba(13, 0, 145, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Decorative glass pattern overlay */
    #navbar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 10% 120%, rgba(255,255,255,0.15) 0%, transparent 40%),
            radial-gradient(circle at 90% -20%, rgba(255,255,255,0.15) 0%, transparent 40%);
        pointer-events: none;
        z-index: -1;
    }

    #navbar.navbar-scrolled {
        background: rgba(13, 0, 145, 0.92);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.35) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    #navbar h1 {
        color: #ffffff;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    #navbar p {
        color: rgba(255, 255, 255, 0.85);
    }

    /* Navbar Link Style */
    .nav-link {
        position: relative;
        padding: 10px 18px;
        border-radius: 50px; /* Pill shape */
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .nav-link:hover {
        color: #1100bb !important;
        background-color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        font-weight: 600;
    }
    .nav-link.active {
        color: #1100bb !important;
        background: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        font-weight: 700;
    }
    .nav-link.active::after {
        display: none;
    }
    
    /* Dropdown Button Style */
    .nav-dropdown-btn {
        padding: 10px 18px;
        border-radius: 50px;
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    .nav-dropdown-btn svg {
        color: rgba(255, 255, 255, 0.7);
        transition: all 0.3s ease;
    }
    .nav-dropdown-btn:hover, .group:hover .nav-dropdown-btn {
        color: #1100bb !important;
        background-color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .group:hover .nav-dropdown-btn svg {
        color: #1100bb;
        transform: rotate(180deg);
    }
    .nav-dropdown-btn.active {
        color: #1100bb !important;
        background-color: white;
        font-weight: 700;
    }
    
    /* Dropdown Menu - Keep White for readability */
    .dropdown-menu {
        min-width: 240px;
        border-radius: 16px;
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        transform-origin: top center;
        animation: dropdownSlideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        padding: 8px;
        margin-top: 15px; /* Spacing from pill */
    }
    .dropdown-menu::before {
        display: none; 
    }
    @keyframes dropdownSlideIn {
        from { 
            opacity: 0; 
            transform: translateY(10px) scale(0.95); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0) scale(1); 
        }
    }
    
    .dropdown-item {
        display: flex;
        align-items: center;
        padding: 10px 16px;
        margin: 2px 0;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #4b5563;
        transition: all 0.2s ease;
    }
    .dropdown-item:hover {
        background: linear-gradient(90deg, rgba(17, 0, 187, 0.08), rgba(59, 130, 246, 0.04));
        color: #1100bb;
        transform: translateX(4px);
    }
    .dropdown-item i {
        width: 24px;
        text-align: center;
        margin-right: 12px;
        color: #9ca3af;
        font-size: 16px;
        transition: all 0.2s ease;
    }
    .dropdown-item:hover i {
        color: #1100bb;
        transform: scale(1.1);
    }
    
    /* Dropdown Separator */
    .dropdown-separator {
        height: 1px;
        background: #f3f4f6;
        margin: 4px 8px;
    }

    /* Mobile Menu Button */
    #mobile-menu-btn {
        color: white !important;
        padding: 8px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.2);
        transition: all 0.3s ease;
    }
    #mobile-menu-btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
    }
    #mobile-menu-btn i {
        color: white !important;
    }
    
    /* Mobile Menu */
    #mobile-menu {
        background: transparent;
        border-top: 1px solid rgba(255,255,255,0.1);
        margin-top: 15px;
        padding-top: 10px;
    }
    #mobile-menu a {
        color: rgba(255,255,255,0.9) !important;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        border-radius: 8px;
        margin-bottom: 4px;
    }
    #mobile-menu a:hover {
        color: #1100bb !important;
        background-color: white;
        padding-left: 12px;
    }
    
    /* Mobile Dropdown Toggles */
    #mobile-menu button {
        color: rgba(255,255,255,0.9) !important;
        padding: 8px 0;
    }
    #mobile-menu button:hover {
        color: white !important;
    }
    #mobile-menu .hidden.pl-4 a {
        font-size: 0.9rem;
        color: rgba(255,255,255,0.7) !important;
        border-bottom: none;
    }
    #mobile-menu .hidden.pl-4 a:hover {
        color: #1100bb !important;
        background: white;
    }
    
    /* Admin section */
    #navbar .border-l {
        border-color: #e5e7eb !important;
    }
    
    .stat-card {
        background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
        border: 1px solid #e5e7eb;
    }
    
    .overlay-gradient {
        background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
    }
</style>
