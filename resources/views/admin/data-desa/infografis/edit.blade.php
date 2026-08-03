<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Infografis - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>.btn-primary{background-color:#1100bb}.btn-primary:hover{background-color:#0d0088}.text-primary{color:#1100bb}.bg-primary{background-color:#1100bb}</style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white border-b fixed w-full top-0 z-50 shadow-sm"><div class="px-4 py-3"><a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3"><div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center"><i class="fas fa-shield-halved text-white"></i></div><h1 class="text-lg font-bold">Admin Panel</h1></a></div></nav>
    <div class="pt-20 pb-8 px-4 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center space-x-3 mb-8"><a href="{{ route('admin.data-desa.infografis') }}" class="text-gray-500 hover:text-primary"><i class="fas fa-arrow-left"></i></a><h2 class="text-2xl font-bold">Edit Infografis</h2></div>
            @if($errors->any())<div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">@foreach($errors->all() as $e)<p class="text-red-600">{{ $e }}</p>@endforeach</div>@endif
            <div class="bg-white rounded-xl border-2 p-6">
                <form action="{{ route('admin.data-desa.infografis.update', $item->id) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
                    <div class="space-y-6">
                        <div><label class="block text-sm font-semibold mb-2">Judul <span class="text-red-500">*</span></label><input type="text" name="judul" value="{{ old('judul', $item->judul) }}" required class="w-full px-4 py-3 border-2 rounded-lg focus:border-[#1100bb] focus:outline-none"></div>
                        <div><label class="block text-sm font-semibold mb-2">Tahun</label><select name="tahun" class="w-full px-4 py-3 border-2 rounded-lg focus:border-[#1100bb] focus:outline-none"><option value="">Pilih Tahun</option>@for($y=date('Y');$y>=2015;$y--)<option value="{{ $y }}" {{ old('tahun', $item->tahun) == $y ? 'selected' : '' }}>{{ $y }}</option>@endfor</select></div>
                        <div><label class="block text-sm font-semibold mb-2">Ringkasan</label><textarea name="ringkasan" rows="4" class="w-full px-4 py-3 border-2 rounded-lg focus:border-[#1100bb] focus:outline-none">{{ old('ringkasan', $item->ringkasan) }}</textarea></div>
                        <div><label class="block text-sm font-semibold mb-2">File PDF</label>@if($item->file_url)<div class="mb-2 p-3 bg-gray-50 rounded-lg"><a href="{{ asset($item->file_url) }}" target="_blank" class="text-primary"><i class="fas fa-file-pdf mr-2"></i>{{ $item->nama_file_asli ?? 'Lihat File' }}</a></div>@endif<input type="file" name="file" accept=".pdf" class="w-full px-4 py-3 border-2 rounded-lg focus:border-[#1100bb] focus:outline-none"><p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah file</p></div>
                    </div>
                    <div class="flex justify-end space-x-4 mt-8 pt-6 border-t"><a href="{{ route('admin.data-desa.infografis') }}" class="px-6 py-3 border-2 rounded-lg hover:bg-gray-50">Batal</a><button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg"><i class="fas fa-save mr-2"></i>Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
