@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-800 tracking-tight">Dashboard Administrasi</h1>
        <p class="text-gray-600 text-sm mt-1">Selamat datang kembali, <span class="font-bold text-[#1100bb]">{{ $admin['name'] ?? 'Administrator' }}</span></p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="{{ route('beranda') }}" target="_blank" class="inline-flex items-center space-x-2 bg-[#1100bb] hover:bg-blue-800 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-md hover:shadow-lg transition">
            <i class="fas fa-globe"></i>
            <span>Lihat Website Publik</span>
            <i class="fas fa-arrow-up-right-from-square text-xs opacity-70"></i>
        </a>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <!-- Stat Card 1 -->
    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md p-6 border-b-4 border-[#1100bb] transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Total Penduduk</p>
                <h3 class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($statistics['total_penduduk'] ?? 6125, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-[#1100bb]">
                <i class="fas fa-users text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md p-6 border-b-4 border-emerald-500 transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Total Kepala Keluarga</p>
                <h3 class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($statistics['total_kk'] ?? 1853, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600">
                <i class="fas fa-house-user text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md p-6 border-b-4 border-purple-500 transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Berita & Artikel</p>
                <h3 class="text-2xl font-extrabold text-gray-900 mt-1">{{ $statistics['total_berita'] ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600">
                <i class="fas fa-newspaper text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Forms Section (Full Width, Large & Easy to Edit) -->
<div class="space-y-8">
    
    <!-- CARD 1: FORM EDIT DATA KEPENDUDUKAN -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50/70 via-indigo-50/40 to-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-[#1100bb] text-white rounded-xl flex items-center justify-center text-lg shadow-md">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-gray-900 text-lg sm:text-xl">Edit Data Kependudukan & Statistik Kelurahan</h3>
                    <p class="text-xs text-gray-500">Angka ini akan langsung memperbarui statistik di Halaman Utama Beranda</p>
                </div>
            </div>
            <span class="hidden sm:inline-block text-xs bg-blue-100 text-[#1100bb] font-extrabold px-3 py-1.5 rounded-full border border-blue-200">
                <i class="fas fa-sync-alt mr-1"></i>Update Otomatis
            </span>
        </div>

        <form action="{{ route('admin.update-kependudukan') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Penduduk -->
                <div class="bg-gray-50/70 p-4 rounded-2xl border border-gray-200">
                    <label for="total_penduduk" class="block text-xs font-black uppercase tracking-wider text-gray-700 mb-2">
                        <i class="fas fa-users text-blue-600 mr-1.5"></i>Total Penduduk (Jiwa)
                    </label>
                    <input type="number" name="total_penduduk" id="total_penduduk" value="{{ old('total_penduduk', $statistics['total_penduduk'] ?? 6125) }}" required min="0" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] focus:ring-4 focus:ring-blue-100 transition font-black text-gray-900 text-xl bg-white">
                </div>

                <!-- Total Kepala Keluarga -->
                <div class="bg-gray-50/70 p-4 rounded-2xl border border-gray-200">
                    <label for="total_kk" class="block text-xs font-black uppercase tracking-wider text-gray-700 mb-2">
                        <i class="fas fa-house-user text-emerald-600 mr-1.5"></i>Total Kepala Keluarga (KK)
                    </label>
                    <input type="number" name="total_kk" id="total_kk" value="{{ old('total_kk', $statistics['total_kk'] ?? 1853) }}" required min="0" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] focus:ring-4 focus:ring-blue-100 transition font-black text-gray-900 text-xl bg-white">
                </div>

                <!-- Jumlah RT -->
                <div class="bg-gray-50/70 p-4 rounded-2xl border border-gray-200">
                    <label for="total_rt" class="block text-xs font-black uppercase tracking-wider text-gray-700 mb-2">
                        <i class="fas fa-layer-group text-purple-600 mr-1.5"></i>Jumlah RT
                    </label>
                    <input type="number" name="total_rt" id="total_rt" value="{{ old('total_rt', $statistics['total_rt'] ?? 14) }}" required min="0" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] focus:ring-4 focus:ring-blue-100 transition font-black text-gray-900 text-xl bg-white">
                </div>

                <!-- Jumlah Lingkungan -->
                <div class="bg-gray-50/70 p-4 rounded-2xl border border-gray-200">
                    <label for="total_lingkungan" class="block text-xs font-black uppercase tracking-wider text-gray-700 mb-2">
                        <i class="fas fa-map-location-dot text-amber-600 mr-1.5"></i>Jumlah Lingkungan
                    </label>
                    <input type="number" name="total_lingkungan" id="total_lingkungan" value="{{ old('total_lingkungan', $statistics['total_lingkungan'] ?? 4) }}" required min="0" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] focus:ring-4 focus:ring-blue-100 transition font-black text-gray-900 text-xl bg-white">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="inline-flex items-center space-x-2 bg-[#1100bb] hover:bg-blue-800 text-white font-extrabold px-8 py-3.5 rounded-xl shadow-lg hover:shadow-xl transition transform hover:scale-105 text-base">
                    <i class="fas fa-save mr-1"></i>
                    <span>Simpan Perubahan Data Kependudukan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- CARD 2: FORM EDIT STRUKTUR ORGANISASI KELURAHAN (BESAR & FULL WIDTH) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50/70 via-indigo-50/40 to-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center text-lg shadow-md">
                    <i class="fas fa-sitemap"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-gray-900 text-lg sm:text-xl">Edit Struktur Organisasi Kelurahan</h3>
                    <p class="text-xs text-gray-500">Ubah nama pimpinan, KASI, Staf, dan Kepala Lingkungan yang tampil pada Halaman Publik Struktur Organisasi</p>
                </div>
            </div>
            <span class="hidden sm:inline-block text-xs bg-indigo-100 text-indigo-700 font-extrabold px-3 py-1.5 rounded-full border border-indigo-200">
                <i class="fas fa-sitemap mr-1"></i>Bagan Publik
            </span>
        </div>

        <form action="{{ route('admin.update-struktur') }}" method="POST" class="p-6 sm:p-8 space-y-8">
            @csrf
            
            <!-- SECTION 1: PIMPINAN KELURAHAN (LURAH & SEKRETARIS) -->
            <div class="bg-gray-50/70 p-6 rounded-2xl border border-gray-200">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-200">
                    <i class="fas fa-user-tie text-[#1100bb] text-lg"></i>
                    <h4 class="text-sm font-black uppercase text-[#1100bb] tracking-wider">1. Pimpinan Kelurahan</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Lurah -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-blue-100 text-[#1100bb] font-extrabold text-xs rounded-full">LURAH</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap Lurah</label>
                            <input type="text" name="lurah_nama" value="{{ old('lurah_nama', data_get($struktur, 'lurah.nama', '-')) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Lurah</label>
                            <input type="text" name="lurah_nip" value="{{ old('lurah_nip', data_get($struktur, 'lurah.nip', '-')) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-mono text-gray-800 text-sm">
                        </div>
                    </div>
                    <!-- Sekretaris Lurah -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 font-extrabold text-xs rounded-full">SEKRETARIS LURAH</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap Sekretaris Lurah</label>
                            <input type="text" name="sekretaris_nama" value="{{ old('sekretaris_nama', data_get($struktur, 'sekretaris.nama', 'SUPRIADI, SH')) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Sekretaris Lurah</label>
                            <input type="text" name="sekretaris_nip" value="{{ old('sekretaris_nip', data_get($struktur, 'sekretaris.nip', 'NIP. 198212192007011006')) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-mono text-gray-800 text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: KEPALA SEKSI (KASI) -->
            <div class="bg-gray-50/70 p-6 rounded-2xl border border-gray-200">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-200">
                    <i class="fas fa-layer-group text-blue-600 text-lg"></i>
                    <h4 class="text-sm font-black uppercase text-blue-800 tracking-wider">2. Jajaran Kepala Seksi (KASI)</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Kasi 1 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 font-extrabold text-[11px] rounded-full">KASI KESOS & KEPEMUDAAN</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pejabat</label>
                            <input type="text" name="kasi_nama_1" value="{{ old('kasi_nama_1', data_get($struktur, 'kasi.0.nama', 'ANDI NURSULAENI, S.SOS')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Pejabat</label>
                            <input type="text" name="kasi_nip_1" value="{{ old('kasi_nip_1', data_get($struktur, 'kasi.0.nip', 'NIP. 19800708 200901 2 006')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-mono text-gray-800 text-sm">
                        </div>
                    </div>

                    <!-- Kasi 2 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 font-extrabold text-[11px] rounded-full">KASI TRANTIB & PEMERINTAH</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pejabat</label>
                            <input type="text" name="kasi_nama_2" value="{{ old('kasi_nama_2', data_get($struktur, 'kasi.1.nama', 'MAPPINONGKO, SE')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Pejabat</label>
                            <input type="text" name="kasi_nip_2" value="{{ old('kasi_nip_2', data_get($struktur, 'kasi.1.nip', 'NIP. 19760811 200901 1 004')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-mono text-gray-800 text-sm">
                        </div>
                    </div>

                    <!-- Kasi 3 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 font-extrabold text-[11px] rounded-full">KASI EKBANG & PEMB. PEREMPUAN</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pejabat</label>
                            <input type="text" name="kasi_nama_3" value="{{ old('kasi_nama_3', data_get($struktur, 'kasi.2.nama', 'SAINAL ABIDIN, S.PD')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Pejabat</label>
                            <input type="text" name="kasi_nip_3" value="{{ old('kasi_nip_3', data_get($struktur, 'kasi.2.nip', 'NIP. 19800421 200902 1 002')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-[#1100bb] font-mono text-gray-800 text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: STAF PELAKSANA -->
            <div class="bg-gray-50/70 p-6 rounded-2xl border border-gray-200">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-200">
                    <i class="fas fa-users text-purple-600 text-lg"></i>
                    <h4 class="text-sm font-black uppercase text-purple-800 tracking-wider">3. Jajaran Staf Pelaksana</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Staf 1 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-purple-50 text-purple-700 font-extrabold text-[11px] rounded-full">STAF 1</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Staf</label>
                            <input type="text" name="staf_nama_1" value="{{ old('staf_nama_1', data_get($struktur, 'staf.0.nama', 'AKHMAD, SH')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-purple-600 font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Staf</label>
                            <input type="text" name="staf_nip_1" value="{{ old('staf_nip_1', data_get($struktur, 'staf.0.nip', 'NIP. 19870105 201503 1 002')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-purple-600 font-mono text-gray-800 text-sm">
                        </div>
                    </div>

                    <!-- Staf 2 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-purple-50 text-purple-700 font-extrabold text-[11px] rounded-full">STAF 2</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Staf</label>
                            <input type="text" name="staf_nama_2" value="{{ old('staf_nama_2', data_get($struktur, 'staf.1.nama', 'BAHRIR')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-purple-600 font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Staf</label>
                            <input type="text" name="staf_nip_2" value="{{ old('staf_nip_2', data_get($struktur, 'staf.1.nip', 'NIP. 19700505 200901 1 000')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-purple-600 font-mono text-gray-800 text-sm">
                        </div>
                    </div>

                    <!-- Staf 3 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <span class="inline-block px-3 py-1 bg-purple-50 text-purple-700 font-extrabold text-[11px] rounded-full">STAF 3</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Staf</label>
                            <input type="text" name="staf_nama_3" value="{{ old('staf_nama_3', data_get($struktur, 'staf.2.nama', 'HERIANTO')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-purple-600 font-bold text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIP Staf</label>
                            <input type="text" name="staf_nip_3" value="{{ old('staf_nip_3', data_get($struktur, 'staf.2.nip', 'NIP. 1972122 9200701 1 003')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-purple-600 font-mono text-gray-800 text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: KEPALA LINGKUNGAN -->
            <div class="bg-gray-50/70 p-6 rounded-2xl border border-gray-200">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-200">
                    <i class="fas fa-map-location-dot text-amber-600 text-lg"></i>
                    <h4 class="text-sm font-black uppercase text-amber-800 tracking-wider">4. Kepala Lingkungan</h4>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Lingkungan 1 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-2">
                        <span class="inline-block px-3 py-1 bg-amber-50 text-amber-800 font-extrabold text-[11px] rounded-full">BORONG RAPPOA</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kepala Lingkungan</label>
                            <input type="text" name="lingkungan_nama_1" value="{{ old('lingkungan_nama_1', data_get($struktur, 'kepala_lingkungan.0.nama', 'YUNUS')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-amber-600 font-bold text-gray-900 text-sm">
                        </div>
                    </div>

                    <!-- Lingkungan 2 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-2">
                        <span class="inline-block px-3 py-1 bg-amber-50 text-amber-800 font-extrabold text-[11px] rounded-full">BENTENG SENGGANG</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kepala Lingkungan</label>
                            <input type="text" name="lingkungan_nama_2" value="{{ old('lingkungan_nama_2', data_get($struktur, 'kepala_lingkungan.1.nama', 'SYARIFUDDIN')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-amber-600 font-bold text-gray-900 text-sm">
                        </div>
                    </div>

                    <!-- Lingkungan 3 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-2">
                        <span class="inline-block px-3 py-1 bg-amber-50 text-amber-800 font-extrabold text-[11px] rounded-full">BONTO MANAI</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kepala Lingkungan</label>
                            <input type="text" name="lingkungan_nama_3" value="{{ old('lingkungan_nama_3', data_get($struktur, 'kepala_lingkungan.2.nama', 'MASITA')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-amber-600 font-bold text-gray-900 text-sm">
                        </div>
                    </div>

                    <!-- Lingkungan 4 -->
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-2">
                        <span class="inline-block px-3 py-1 bg-amber-50 text-amber-800 font-extrabold text-[11px] rounded-full">BANGSALAYYA</span>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kepala Lingkungan</label>
                            <input type="text" name="lingkungan_nama_4" value="{{ old('lingkungan_nama_4', data_get($struktur, 'kepala_lingkungan.3.nama', 'MUKRI FAHMI, S.PD., M.PD')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border-2 border-gray-300 focus:border-amber-600 font-bold text-gray-900 text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 flex justify-end">
                <button type="submit" class="inline-flex items-center space-x-2 bg-[#1100bb] hover:bg-blue-800 text-white font-extrabold px-8 py-4 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:scale-105 text-base">
                    <i class="fas fa-save mr-1"></i>
                    <span>Simpan Struktur Organisasi Kelurahan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Developer Credit Card -->
    <div class="bg-gradient-to-br from-[#1100bb] via-blue-800 to-indigo-900 rounded-2xl shadow-lg p-6 text-white relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="bg-amber-400/20 text-amber-300 text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-amber-400/30">
                    Sistem Website
                </span>
                <h3 class="font-extrabold text-xl mt-2 mb-1">KKNT 116 UNHAS</h3>
                <p class="text-xs text-blue-100 opacity-90 leading-relaxed">
                    Website Resmi Kelurahan Borong Rappoa dikembangkan oleh:
                </p>
            </div>
            <div class="pt-3 md:pt-0 md:border-l border-white/20 md:pl-6 text-left md:text-right">
                <p class="text-sm font-extrabold text-white">Muslih Khairu Alief Rahman</p>
                <p class="text-xs text-blue-200 font-medium">Sistem Informasi • UNHAS</p>
            </div>
        </div>
    </div>

</div>
@endsection
