@extends('layouts.admin')

@section('title', 'Kelola Video Pengenalan')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-video text-gray-600 mr-2"></i>Kelola Video
            </h2>
            <p class="text-gray-600">Daftar video profi desa dan kegiatan</p>
        </div>
        <a href="{{ route('admin.video.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow">
            <i class="fas fa-plus mr-2"></i>Tambah Video
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-green-400 mr-3"></i>
        <p class="text-sm text-green-700 font-semibold">{{ session('success') }}</p>
    </div>
</div>
@endif

<!-- Video List -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($videoList as $video)
    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden group hover:shadow-lg transition">
        <div class="aspect-w-16 aspect-h-9 bg-gray-100">
             <iframe class="w-full h-48" src="https://www.youtube.com/embed/{{ $video->video_id }}" title="{{ $video->judul }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        <div class="p-4">
            <h3 class="font-bold text-gray-800 mb-2 line-clamp-1" title="{{ $video->judul }}">{{ $video->judul }}</h3>
            <p class="text-sm text-gray-500 line-clamp-2 mb-4">{{ $video->deskripsi }}</p>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($video->created_at)->format('d M Y') }}</span>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.video.edit', $video->id) }}" class="p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.video.delete', $video->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus video ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-12 text-center text-gray-500">
        <i class="fas fa-film text-4xl mb-4"></i>
        <p class="font-semibold">Belum ada video</p>
        <p class="text-sm">Klik tombol Tambah Video untuk menambahkan</p>
    </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $videoList->links() }}
</div>
@endsection
