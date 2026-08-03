@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
<div>
    <div>
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">
                            <i class="fas fa-edit text-gray-600 mr-2"></i>Edit Berita
                        </h2>
                        <p class="text-gray-600">Perbarui informasi berita</p>
                    </div>
                    <a href="{{ route('admin.berita.index') }}" class="px-4 py-2 bg-white border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.berita.update', $id) }}" method="POST" enctype="multipart/form-data" class="bg-white border-2 border-gray-300 rounded-xl p-8 shadow-md" data-aos="fade-up">
                @csrf
                @method('PUT')

                <!-- Judul -->
                <div class="mb-6">
                    <label for="judul" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-heading mr-2"></i>Judul Berita <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="judul" 
                        id="judul" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition @error('judul') border-red-500 @enderror"
                        placeholder="Masukkan judul berita..."
                        value="{{ old('judul', $berita['judul']) }}"
                    >
                    @error('judul')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div class="mb-6">
                    <label for="kategori" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2"></i>Kategori <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="kategori" 
                        id="kategori" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition @error('kategori') border-red-500 @enderror"
                        placeholder="Masukkan kategori berita (contoh: Pembangunan, Kesehatan, dll)..."
                        value="{{ old('kategori', $berita['kategori']) }}"
                    >
                    @error('kategori')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Kegiatan -->
                <div class="mb-6">
                    <label for="tanggal_kegiatan" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-calendar-day mr-2"></i>Tanggal Kegiatan <span class="text-gray-500 text-xs">(Opsional)</span>
                    </label>
                    <input 
                        type="date" 
                        name="tanggal_kegiatan" 
                        id="tanggal_kegiatan" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition @error('tanggal_kegiatan') border-red-500 @enderror"
                        value="{{ old('tanggal_kegiatan', isset($berita['tanggal_kegiatan']) ? \Carbon\Carbon::parse($berita['tanggal_kegiatan'])->format('Y-m-d') : '') }}"
                    >
                    <p class="mt-1 text-xs text-gray-500">Tanggal pelaksanaan kegiatan (jika berita terkait kegiatan)</p>
                    @error('tanggal_kegiatan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ringkasan -->
                <div class="mb-6">
                    <label for="ringkasan" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2"></i>Ringkasan <span class="text-red-600">*</span>
                    </label>
                    <textarea 
                        name="ringkasan" 
                        id="ringkasan" 
                        rows="3" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition @error('ringkasan') border-red-500 @enderror"
                        placeholder="Tulis ringkasan singkat berita (maksimal 200 karakter)..."
                    >{{ old('ringkasan', $berita['ringkasan']) }}</textarea>
                    @error('ringkasan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Upload Gambar Berita -->
                <div class="mb-6">
                    <label for="gambar" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-image mr-2"></i>Gambar Berita
                    </label>
                    
                    @if(isset($berita['gambar']) && $berita['gambar'])
                    <!-- Gambar Lama -->
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                        <img src="{{ asset('storage/berita/' . $berita['gambar']) }}" alt="Current" class="w-full max-w-md h-64 object-cover rounded-lg shadow-lg border-2 border-gray-200">
                    </div>
                    @endif
                    
                    <div class="flex items-center space-x-4">
                        <label class="flex-1">
                            <input 
                                type="file" 
                                name="gambar" 
                                id="gambar" 
                                accept="image/*"
                                class="hidden"
                                onchange="previewImage(event)"
                            >
                            <div class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg hover:border-gray-500 transition cursor-pointer text-center">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-600">{{ isset($berita['gambar']) && $berita['gambar'] ? 'Klik untuk ganti gambar' : 'Klik untuk upload gambar' }}</p>
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF (Max: 2MB)</p>
                            </div>
                        </label>
                    </div>
                    <!-- Preview Gambar Baru -->
                    <div id="imagePreview" class="mt-4 hidden">
                        <p class="text-sm text-gray-600 mb-2">Preview gambar baru:</p>
                        <img id="preview" src="" alt="Preview" class="w-full max-w-md h-64 object-cover rounded-lg shadow-lg border-2 border-blue-200">
                    </div>
                    @error('gambar')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konten (TinyMCE) -->
                <div class="mb-6">
                    <label for="konten" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-file-alt mr-2"></i>Konten Berita <span class="text-red-600">*</span>
                    </label>
                    <textarea 
                        name="konten" 
                        id="konten" 
                        rows="15" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition @error('konten') border-red-500 @enderror"
                    >{{ old('konten', $berita['konten']) }}</textarea>
                    @error('konten')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.berita.index') }}" class="px-6 py-3 bg-white border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-gray-800 hover:bg-gray-900 text-white rounded-lg transition font-semibold">
                        <i class="fas fa-save mr-2"></i>Update Berita
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Preview Image Script -->
<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>

<!-- TinyMCE -->
<script src="https://cdn.tiny.cloud/1/q6lydwljv7rufsfk63h2hc2qipn8cjoiy3mbr16xdl3dwpmd/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<script>
  tinymce.init({
    selector: '#konten',
    height: 500,
    menubar: false,
    plugins: [
      'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
      'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
      'insertdatetime', 'media', 'table', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
    content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }',
    setup: function(editor) {
      editor.on('change', function() {
        editor.save();
      });
    }
  });

  document.querySelector('form').addEventListener('submit', function(e) {
    tinymce.triggerSave();
  });
</script>
@endsection
