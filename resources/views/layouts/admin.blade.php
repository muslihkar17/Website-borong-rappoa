<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Dashboard') | Kelurahan Borong Rappoa</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        .sidebar {
            transition: all 0.3s ease-in-out;
            width: 280px;
            background: #1e293b;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 50;
            color: white;
            overflow-y: auto;
        }

        /* Custom Scrollbar for Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: #1e293b; 
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #475569; 
            border-radius: 3px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #64748b; 
        }

        .main-content {
            margin-left: 280px;
            transition: all 0.3s ease-in-out;
            min-height: 100vh;
            background-color: #f3f4f6;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #cbd5e1;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            background-color: #334155;
            color: white;
            border-left-color: #3b82f6;
        }

        .nav-item i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        /* Submenu */
        .submenu {
            background-color: #0f172a;
            overflow: hidden;
            display: none;
        }
        
        .submenu.open {
            display: block;
        }

        .submenu-item {
            padding: 10px 20px 10px 56px;
            display: block;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .submenu-item:hover, .submenu-item.active {
            color: white;
            background-color: #1e293b;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <!-- Brand -->
        <div class="p-6 border-b border-gray-700 flex items-center mb-2">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-10 mr-3">
            @else
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-landmark text-white"></i>
                </div>
            @endif
            <div>
                <h2 class="font-bold text-lg leading-tight">Admin Panel</h2>
                <p class="text-xs text-gray-400">Kelurahan Borong Rappoa</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="py-4">
            <p class="px-6 text-xs text-gray-500 uppercase font-semibold mb-2 tracking-wider">Menu Utama</p>
            
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>

            <p class="px-6 text-xs text-gray-500 uppercase font-semibold mb-2 mt-6 tracking-wider">Konten Website</p>
            
            <!-- Berita -->
            <a href="{{ route('admin.berita.create') }}" class="nav-item {{ request()->routeIs('admin.berita*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i>
                <span>Berita & Artikel</span>
            </a>

            <div class="mt-8 border-t border-gray-700 pt-4 px-6 pb-20">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition flex items-center justify-center">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="main-content flex flex-col min-h-screen">
        <!-- Topbar Mobile -->
        <header class="bg-white shadow p-4 md:hidden flex justify-between items-center sticky top-0 z-40">
            <div class="flex items-center">
                <button onclick="toggleSidebar()" class="text-gray-700 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <span class="ml-4 font-bold text-gray-800">Admin Panel</span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-6 md:p-8">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                    <p class="font-bold">Error!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
        
        <!-- Simple Footer -->
        <footer class="bg-white p-4 text-center text-xs text-gray-500 border-t">
            &copy; {{ date('Y') }} Pemerintah Kelurahan Borong Rappoa. All rights reserved.
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        function toggleSubmenu(id) {
            const menu = document.getElementById(id);
            menu.classList.toggle('open');
            const icon = event.currentTarget.querySelector('.fa-chevron-down');
            if(icon) {
                icon.style.transform = menu.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0)';
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
