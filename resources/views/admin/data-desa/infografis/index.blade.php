<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Infografis - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>.btn-primary{background-color:#1100bb}.btn-primary:hover{background-color:#0d0088}.text-primary{color:#1100bb}.bg-primary{background-color:#1100bb}</style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white border-b fixed w-full top-0 z-50 shadow-sm"><div class="px-4 py-3 flex items-center justify-between"><a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3"><div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center"><i class="fas fa-shield-halved text-white"></i></div><h1 class="text-lg font-bold">Admin Panel</h1></a><form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="text-red-600"><i class="fas fa-sign-out-alt"></i></button></form></div></nav>
    <div class="pt-20 pb-8 px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                <div class="flex items-center space-x-3 mb-4 md:mb-0"><a href="{{ route('admin.data-desa') }}" class="text-gray-500 hover:text-primary"><i class="fas fa-arrow-left"></i></a><div><h2 class="text-2xl font-bold">Kelola Infografis</h2><p class="text-gray-600">Dokumen Infografis Desa</p></div></div>
                <a href="{{ route('admin.data-desa.infografis.create') }}" class="btn-primary text-white px-6 py-3 rounded-lg font-semibold"><i class="fas fa-plus mr-2"></i>Tambah</a>
            </div>
            @if(session('success'))<div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6"><p class="text-green-700">{{ session('success') }}</p></div>@endif
            <div class="bg-white rounded-xl border-2 overflow-hidden">
                @if($data->count() > 0)
                <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-6 py-4 text-left text-xs font-bold uppercase">No</th><th class="px-6 py-4 text-left text-xs font-bold uppercase">Judul</th><th class="px-6 py-4 text-left text-xs font-bold uppercase">Tahun</th><th class="px-6 py-4 text-left text-xs font-bold uppercase">File</th><th class="px-6 py-4 text-center text-xs font-bold uppercase">Aksi</th></tr></thead>
                <tbody class="divide-y">@foreach($data as $i => $item)<tr class="hover:bg-gray-50"><td class="px-6 py-4">{{ ($data->currentPage()-1)*$data->perPage()+$i+1 }}</td><td class="px-6 py-4 font-semibold">{{ $item->judul }}</td><td class="px-6 py-4">@if($item->tahun)<span class="px-3 py-1 bg-primary text-white text-xs rounded-full">{{ $item->tahun }}</span>@else - @endif</td><td class="px-6 py-4">@if($item->file_url)<a href="{{ asset($item->file_url) }}" target="_blank" class="text-primary"><i class="fas fa-file-pdf"></i></a>@else - @endif</td><td class="px-6 py-4 text-center"><a href="{{ route('admin.data-desa.infografis.edit', $item->id) }}" class="p-2 bg-yellow-100 text-yellow-600 rounded-lg inline-block"><i class="fas fa-edit"></i></a><form action="{{ route('admin.data-desa.infografis.delete', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="p-2 bg-red-100 text-red-600 rounded-lg"><i class="fas fa-trash"></i></button></form></td></tr>@endforeach</tbody></table>
                @if($data->hasPages())<div class="p-4">{{ $data->links() }}</div>@endif
                @else<div class="p-12 text-center text-gray-500">Belum ada data</div>@endif
            </div>
        </div>
    </div>
</body>
</html>
