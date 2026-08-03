@extends('layouts.admin')

@section('title', 'Kelola Berita Desa')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-newspaper text-gray-600 mr-2"></i>Kelola Berita
            </h2>
            <p class="text-gray-600">Daftar berita dan artikel kegiatan desa</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow">
            <i class="fas fa-plus mr-2"></i>Tambah Berita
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

<!-- Berita List -->
<div class="bg-white border-2 border-gray-300 rounded-xl overflow-hidden shadow-md">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b-2 border-gray-300">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Gambar</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Judul & Ringkasan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Info</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($beritaList as $index => $berita)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap align-top">
                        <span class="text-sm font-medium text-gray-700">{{ $loop->iteration }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap align-top">
                        @if($berita->gambar && file_exists(public_path('storage/berita/' . $berita->gambar)))
                            <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-24 h-16 object-cover rounded-lg border">
                        @else
                            <div class="w-24 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 align-top">
                        <p class="text-sm font-bold text-gray-800 mb-1 line-clamp-2">{{ $berita->judul }}</p>
                        <p class="text-xs text-gray-500 line-clamp-2">{{ $berita->ringkasan }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap align-top">
                        <div class="text-xs space-y-1">
                            <p class="text-gray-600"><i class="fas fa-tag w-5"></i>{{ $berita->kategori }}</p>
                            <p class="text-gray-600"><i class="fas fa-calendar w-5"></i>{{ \Carbon\Carbon::parse($berita->tanggal)->format('d M Y') }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center align-top">
                        <div class="flex items-center justify-center space-x-2">
                             <!-- Link to public view for verification (optional) -->
                            <a href="{{ route('detail-berita', $berita->id) }}" 
                               class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition text-sm"
                               target="_blank" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.berita.edit', $berita->id) }}" 
                               class="px-3 py-1.5 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg transition text-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.berita.delete', $berita->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition text-sm" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="text-gray-500">
                            <i class="fas fa-newspaper text-4xl mb-4"></i>
                            <p class="font-semibold">Belum ada berita</p>
                            <p class="text-sm">Klik tombol Tambah Berita untuk membuat berita baru</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $beritaList->links() }}
    </div>
</div>
@endsection
