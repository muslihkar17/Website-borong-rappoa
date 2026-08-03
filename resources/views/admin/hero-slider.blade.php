<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Kelola Slider Hero | Kelurahan Borong Rappoa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        #pageLoader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        #pageLoader.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .loader-content {
            text-align: center;
        }
        .page-spinner {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
        }
        .page-spinner-ring {
            position: absolute;
            border: 5px solid transparent;
            border-radius: 50%;
            animation: spinPage 1.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
        }
        .page-spinner-ring:nth-child(1) {
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-top-color: #667eea;
            border-right-color: #667eea;
            border-bottom-color: rgba(102,126,234,0.3);
            animation-duration: 1.2s;
        }
        .page-spinner-ring:nth-child(2) {
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
            border-top-color: #764ba2;
            border-right-color: #764ba2;
            border-bottom-color: rgba(118,75,162,0.3);
            animation-duration: 1.6s;
            animation-direction: reverse;
        }
        .page-spinner-ring:nth-child(3) {
            top: 30px;
            left: 30px;
            right: 30px;
            bottom: 30px;
            border-top-color: #a78bfa;
            border-right-color: #a78bfa;
            border-bottom-color: rgba(167,139,250,0.3);
            animation-duration: 2s;
        }
        @keyframes spinPage {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .loader-subtext {
            color: #6b7280;
            font-size: 16px;
            font-weight: 500;
        }
        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Page Loader -->
    <div id="pageLoader">
        <div class="loader-content">
            <div class="page-spinner">
                <div class="page-spinner-ring"></div>
                <div class="page-spinner-ring"></div>
                <div class="page-spinner-ring"></div>
            </div>
            <div class="loader-subtext">Mohon tunggu sebentar</div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl p-6 max-w-md w-full shadow-2xl">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Konfirmasi Hapus</h3>
                    <p class="text-sm text-gray-600">Slider akan dihapus permanen</p>
                </div>
            </div>
            <p class="text-gray-600 mb-6" id="deleteMessage">Apakah Anda yakin ingin menghapus slider ini?</p>
            <div class="flex justify-end space-x-3">
                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-medium">
                        <i class="fas fa-trash mr-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    <!-- Top Navbar -->
    <nav class="bg-white border-b border-gray-200 fixed w-full top-0 z-40 shadow-sm">
        <div class="px-4 py-3">
            <div class="flex items-center justify-between">
                <!--<div class="flex items-center space-x-4">-->
                    <!--<a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-800 transition flex items-center">-->
                    <!--    <i class="fas fa-arrow-left mr-2"></i>-->
                    <!--    <span class="font-medium">Kembali</span>-->
                    <!--</a>-->
                    <!--<div class="border-l border-gray-300 h-6"></div>-->
                    <h1 class="text-lg font-bold text-gray-800">Kelola Hero Slider</h1>
                </div>

                <!--<form action="{{ route('admin.logout') }}" method="POST" class="inline">-->
                <!--    @csrf-->
                <!--    <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition flex items-center">-->
                <!--        <i class="fas fa-sign-out-alt mr-2"></i>-->
                <!--        <span>Logout</span>-->
                <!--    </button>-->
                <!--</form>-->
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="pt-20 pb-8 px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            {{-- Notification --}}
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm fade-in flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-500"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                    <button onclick="this.parentElement.style.display='none'" class="ml-auto text-green-500 hover:text-green-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-sm fade-in">
                    <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                    <div>
                        <strong class="font-medium">Terjadi kesalahan:</strong>
                        <ul class="list-disc list-inside mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="ml-auto text-red-500 hover:text-red-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            {{-- Upload New Slider --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-cloud-upload-alt text-purple-600 mr-2"></i>Upload Gambar Slider Baru
                    </h2>
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                        <i class="fas fa-info-circle mr-1"></i>{{ $sliders->count() }} slider aktif
                    </span>
                </div>

                <form action="{{ route('admin.hero-slider.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-image mr-1"></i>Gambar Slider <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="file" name="image" accept="image/*" required
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 border-2 border-gray-200 rounded-lg cursor-pointer focus:border-purple-500 transition">
                                <div id="imagePreview" class="hidden mt-3 p-4 border-2 border-dashed border-gray-300 rounded-lg text-center">
                                    <img id="previewImg" class="max-h-32 mx-auto rounded" alt="Preview">
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maks 5MB. Rekomendasi: 1920x1080px</p>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-heading mr-1"></i>Judul (Opsional)
                                </label>
                                <input type="text" name="title" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition" placeholder="Contoh: Pemandangan Desa">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-align-left mr-1"></i>Deskripsi (Opsional)
                                </label>
                                <input type="text" name="description" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition" placeholder="Keterangan singkat">
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-8 py-3 rounded-lg transition shadow-lg">
                            <i class="fas fa-plus-circle mr-2"></i>Upload Slider
                        </button>
                    </div>
                </form>
            </div>

            {{-- Slider List --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-images text-blue-600 mr-2"></i>Daftar Slider
                    </h2>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $sliders->count() }} total
                        </span>
                        <button onclick="location.reload()" class="text-gray-500 hover:text-gray-700 p-2 rounded-lg hover:bg-gray-100 transition">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                @if($sliders->isEmpty())
                    <div class="text-center py-16 fade-in">
                        <div class="mx-auto w-24 h-24 bg-linear-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center mb-4 shadow-lg">
                            <i class="fas fa-images text-blue-600 text-3xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada slider</h3>
                        <p class="text-gray-500 mb-6 max-w-md mx-auto">Silakan upload gambar slider pertama Anda untuk memulai menampilkan galeri foto di halaman beranda.</p>
                        <button onclick="document.querySelector('input[type=file]').scrollIntoView({behavior: 'smooth'}); document.querySelector('input[type=file]').click()" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg transition shadow-lg transform hover:scale-105">
                            <i class="fas fa-plus mr-2"></i>Upload Slider Pertama
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($sliders as $slider)
                        <div class="bg-white border-2 {{ $slider->is_active ? 'border-green-300' : 'border-gray-200' }} rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-200 hover-scale group">
                            <div class="relative">
                                <div class="aspect-video bg-gray-100 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset($slider->image_path) }}" alt="{{ $slider->title ?? 'Slider' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'300\'%3E%3Crect fill=\'%23ddd\' width=\'400\' height=\'300\'/%3E%3Ctext fill=\'%23999\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-family=\'Arial\' font-size=\'14\'%3EGambar tidak ditemukan%3C/text%3E%3C/svg%3E';">
                                </div>

                                {{-- Status Badge --}}
                                @if($slider->is_active)
                                    <div class="absolute top-3 right-3 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                        <i class="fas fa-check mr-1"></i>Aktif
                                    </div>
                                @else
                                    <div class="absolute top-3 right-3 bg-gray-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                        <i class="fas fa-eye-slash mr-1"></i>Nonaktif
                                    </div>
                                @endif

                                {{-- Order Indicator --}}
                                <div class="absolute bottom-3 left-3 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                                    #{{ $slider->order }}
                                </div>
                            </div>

                            <div class="p-4">
                                <div class="mb-3">
                                    @if($slider->title)
                                        <h3 class="font-bold text-gray-800 mb-1 text-lg leading-tight">{{ $slider->title }}</h3>
                                    @endif
                                    @if($slider->description)
                                        <p class="text-sm text-gray-600 leading-relaxed">{{ $slider->description }}</p>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                                    <span><i class="fas fa-calendar mr-1"></i>{{ $slider->created_at->format('d M Y') }}</span>
                                    <span><i class="fas fa-file-image mr-1"></i>@if(file_exists(public_path($slider->image_path))) {{ number_format(filesize(public_path($slider->image_path)) / 1024, 1) }} KB @else - @endif</span>
                                </div>

                                <div class="flex space-x-2">
                                    <form action="{{ route('admin.hero-slider.toggle', $slider->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full {{ $slider->is_active ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} text-white text-sm font-semibold py-2 rounded-lg transition shadow-sm">
                                            <i class="fas {{ $slider->is_active ? 'fa-eye-slash' : 'fa-eye' }} mr-1"></i>
                                            {{ $slider->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <button onclick="openDeleteModal({{ $slider->id }}, '{{ $slider->title ?? 'Slider #' . $slider->id }}')" class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-3 py-2 rounded-lg transition shadow-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Hide page loader when page is fully loaded
        window.addEventListener('load', function() {
            const loader = document.getElementById('pageLoader');
            if (loader) {
                loader.classList.add('hidden');
            }
        });

        // Image Preview
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // Delete Modal
        let deleteSliderId = null;

        function openDeleteModal(id, title) {
            deleteSliderId = id;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteMessage').innerHTML = `Apakah Anda yakin ingin menghapus slider "${title}"? Tindakan ini tidak dapat dibatalkan.`;
            document.getElementById('deleteForm').action = `/admin/hero-slider/${id}`;
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            deleteSliderId = null;
        }

        // Close modals when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
