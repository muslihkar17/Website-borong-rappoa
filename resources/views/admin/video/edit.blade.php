@extends('layouts.admin')

@section('title', 'Edit Video')

@section('content')
<div>
    <div>
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">
                            <i class="fas fa-edit text-purple-600 mr-2"></i>Edit Video Pengenalan
                        </h2>
                        <p class="text-gray-600">Perbarui informasi video pengenalan desa</p>
                    </div>
                    <a href="{{ route('admin.video.index') }}" class="px-4 py-2 bg-white border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
            <div class="mb-8 bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl" data-aos="fade-down">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-2xl mr-4 mt-1"></i>
                    <div>
                        <p class="font-bold mb-2">Terjadi kesalahan:</p>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <!-- Form -->
            <form action="{{ route('admin.video.update', $video->id) }}" method="POST" class="bg-white border-2 border-gray-300 rounded-xl p-8 shadow-md" data-aos="fade-up">
                @csrf
                @method('PUT')

                <!-- Judul -->
                <div class="mb-6">
                    <label for="judul" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-heading mr-2"></i>Judul Video <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="judul" 
                        id="judul" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition @error('judul') border-red-500 @enderror"
                        placeholder="Contoh: Profil Kelurahan Borong Rappoa 2024"
                        value="{{ old('judul', $video->judul) }}"
                    >
                    @error('judul')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- YouTube URL -->
                <div class="mb-6">
                    <label for="youtube_url" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fab fa-youtube mr-2"></i>URL YouTube <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="youtube_url" 
                        id="youtube_url" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition @error('youtube_url') border-red-500 @enderror"
                        placeholder="https://www.youtube.com/watch?v=xxxxx atau https://youtu.be/xxxxx"
                        value="{{ old('youtube_url', $video->youtube_url) }}"
                    >
                    @error('youtube_url')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-600">
                        <i class="fas fa-info-circle mr-1"></i>Contoh: https://www.youtube.com/watch?v=dQw4w9WgXcQ atau https://youtu.be/dQw4w9WgXcQ
                    </p>
                </div>

                <!-- Preview Video -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-video mr-2"></i>Preview Video
                    </label>
                    <div class="relative aspect-video bg-gray-900 rounded-lg overflow-hidden">
                        <iframe 
                            class="w-full h-full"
                            src="{{ $video->embed_url }}" 
                            title="{{ $video->judul }}"
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-6">
                    <label for="deskripsi" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2"></i>Deskripsi <span class="text-red-600">*</span>
                    </label>
                    <textarea 
                        name="deskripsi" 
                        id="deskripsi" 
                        rows="4" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition @error('deskripsi') border-red-500 @enderror"
                        placeholder="Tulis deskripsi singkat tentang video ini..."
                    >{{ old('deskripsi', $video->deskripsi) }}</textarea>
                    @error('deskripsi')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Urutan -->
                <div class="mb-6">
                    <label for="urutan" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-sort-numeric-down mr-2"></i>Urutan Tampilan
                    </label>
                    <input 
                        type="number" 
                        name="urutan" 
                        id="urutan" 
                        min="0"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                        placeholder="0"
                        value="{{ old('urutan', $video->urutan) }}"
                    >
                    <p class="mt-2 text-sm text-gray-600">
                        <i class="fas fa-info-circle mr-1"></i>Angka lebih kecil akan ditampilkan lebih dulu
                    </p>
                </div>

                <!-- Status Aktif -->
                <div class="mb-6">
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            id="is_active" 
                            class="w-5 h-5 text-purple-600 border-2 border-gray-300 rounded focus:ring-purple-500"
                            {{ old('is_active', $video->is_active) ? 'checked' : '' }}
                        >
                        <label for="is_active" class="ml-3 text-sm font-semibold text-gray-700">
                            <i class="fas fa-eye mr-2"></i>Tampilkan video ini di halaman publik
                        </label>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.video.index') }}" class="px-6 py-3 bg-white border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-100 transition">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-lg font-semibold hover:shadow-lg transition">
                        <i class="fas fa-save mr-2"></i>Update Video
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
