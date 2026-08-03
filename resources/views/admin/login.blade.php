@extends('layouts.app')

@section('title', 'Login Admin - Portal Resmi Kelurahan Borong Rappoa')

@section('content')
<section class="py-16 sm:py-24 bg-gray-50 min-h-[85vh] flex items-center justify-center mt-16 sm:mt-20">
    <div class="container mx-auto px-4 max-w-md">
        
        <!-- Header Badge -->
        <div class="text-center mb-8" data-aos="fade-up">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-[#1100bb]/10 text-[#1100bb] rounded-2xl mb-4 shadow-sm border border-[#1100bb]/20">
                <i class="fas fa-user-shield text-2xl"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Login Administrasi
            </h1>
            <p class="text-gray-600 text-sm mt-1">Portal pengelola resmi Kelurahan Borong Rappoa</p>
        </div>

        <!-- Security Warning Alert -->
        <div class="bg-amber-50 border-2 border-amber-200 p-4 mb-6 rounded-2xl text-amber-800 text-xs sm:text-sm flex items-center space-x-3 shadow-sm" data-aos="fade-up" data-aos-delay="100">
            <div class="w-8 h-8 bg-amber-200/60 rounded-xl flex items-center justify-center text-amber-700 shrink-0">
                <i class="fas fa-shield-halved text-base"></i>
            </div>
            <p class="leading-tight">
                <strong>Area Terbatas!</strong> Halaman ini khusus untuk administrator pengelola portal.
            </p>
        </div>

        <!-- Login Card Container -->
        <div class="bg-white border-2 border-gray-200 hover:border-[#1100bb] rounded-3xl p-6 sm:p-8 shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
            
            @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 p-3.5 mb-5 rounded-xl text-rose-700 text-xs sm:text-sm flex items-center space-x-3">
                <i class="fas fa-circle-exclamation text-rose-500 text-base"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                
                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        <i class="fas fa-envelope text-[#1100bb] mr-1.5"></i>Email Admin
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        required 
                        autocomplete="email"
                        class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:bg-white focus:border-[#1100bb] focus:ring-4 focus:ring-[#1100bb]/10 transition-all outline-none @error('email') border-rose-500 bg-rose-50/50 @enderror"
                        placeholder="admin@example.com"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                    <p class="mt-1.5 text-xs text-rose-600 font-semibold flex items-center">
                        <i class="fas fa-circle-exclamation mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        <i class="fas fa-lock text-[#1100bb] mr-1.5"></i>Kata Sandi
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            required 
                            autocomplete="current-password"
                            class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:bg-white focus:border-[#1100bb] focus:ring-4 focus:ring-[#1100bb]/10 transition-all outline-none @error('password') border-rose-500 bg-rose-50/50 @enderror"
                            placeholder="••••••••"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword()"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#1100bb] p-1 transition-colors"
                            title="Tampilkan Kata Sandi"
                        >
                            <i class="fas fa-eye text-sm" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                    <p class="mt-1.5 text-xs text-rose-600 font-semibold flex items-center">
                        <i class="fas fa-circle-exclamation mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            id="remember"
                            class="w-4 h-4 text-[#1100bb] border-gray-300 rounded focus:ring-[#1100bb]"
                        >
                        <span class="ml-2 text-xs text-gray-600 font-medium">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit"
                    class="w-full bg-[#1100bb] hover:bg-blue-800 text-white font-bold py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-[#1100bb]/30 transition-all duration-300 flex items-center justify-center space-x-2 text-sm"
                >
                    <i class="fas fa-right-to-bracket"></i>
                    <span>Masuk ke Dashboard Admin</span>
                </button>
            </form>

            <!-- Security Footer Info -->
            <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                <div class="flex items-center justify-center space-x-4 text-[11px] text-gray-500 font-medium">
                    <span><i class="fas fa-lock text-emerald-600 mr-1"></i>Enkripsi SSL</span>
                    <span><i class="fas fa-user-shield text-[#1100bb] mr-1"></i>Akses Terproteksi</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2">
                    IP Address: <span class="font-mono text-gray-600">{{ request()->ip() }}</span>
                </p>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="{{ route('beranda') }}" class="inline-flex items-center text-xs font-bold text-gray-600 hover:text-[#1100bb] transition-all duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda Website
            </a>
        </div>

    </div>
</section>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
@endsection
