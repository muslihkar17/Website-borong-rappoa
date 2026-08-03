<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Desa - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>.btn-primary{background-color:#1100bb}.btn-primary:hover{background-color:#0d0088}.text-primary{color:#1100bb}.bg-primary{background-color:#1100bb}</style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white border-b fixed w-full top-0 z-50 shadow-sm">
        <div class="px-4 py-3 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center"><i class="fas fa-shield-halved text-white"></i></div>
                <h1 class="text-lg font-bold">Admin Panel</h1>
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="text-red-600 hover:text-red-700"><i class="fas fa-sign-out-alt"></i></button></form>
        </div>
    </nav>
    
    <div class="pt-20 pb-8 px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center space-x-3 mb-8">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-primary"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <h2 class="text-2xl font-bold">Kelola Data Desa</h2>
                    <p class="text-gray-600">Kelola dokumen infografis desa</p>
                </div>
            </div>

            @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6"><p class="text-green-700">{{ session('success') }}</p></div>
            @endif

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Infografis -->
                <a href="{{ route('admin.data-desa.infografis') }}" class="bg-white rounded-xl border-2 border-gray-200 p-6 hover:border-[#1100bb] hover:shadow-lg transition group">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center group-hover:bg-[#1100bb] transition">
                            <i class="fas fa-chart-pie text-2xl text-purple-600 group-hover:text-white transition"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Infografis</h3>
                            <p class="text-sm text-gray-500">{{ $stats['infografis'] ?? 0 }} dokumen</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
