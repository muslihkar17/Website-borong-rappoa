<?php
/**
 * Diagnostik PDF Publikasi
 * Upload ke hosting untuk debug
 */

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle($request = Illuminate\Http\Request::capture());

echo "<h1>🔍 Diagnostik PDF Publikasi</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;} .ok{color:green;} .error{color:red;} pre{background:#f5f5f5;padding:10px;border-radius:5px;overflow-x:auto;}</style>";

// 1. Cek folder storage
echo "<h2>1. Cek Folder Storage</h2>";
$folders = [
    'public/storage' => public_path('storage'),
    'public/storage/publikasi' => public_path('storage/publikasi'),
    'public/storage/publikasi/apb-desa' => public_path('storage/publikasi/apb-desa'),
    'public/storage/publikasi/realisasi-apb' => public_path('storage/publikasi/realisasi-apb'),
    'public/storage/publikasi/rpjmdes' => public_path('storage/publikasi/rpjmdes'),
    'public/storage/publikasi/rkpd' => public_path('storage/publikasi/rkpd'),
    'public/storage/publikasi/transparansi' => public_path('storage/publikasi/transparansi'),
    'public/storage/publikasi/program-masuk-desa' => public_path('storage/publikasi/program-masuk-desa'),
    'public/storage/publikasi/pembagunan' => public_path('storage/publikasi/pembagunan'),
];

echo "<table border='1' cellpadding='8'><tr><th>Folder</th><th>Path</th><th>Status</th><th>Writable</th></tr>";
foreach ($folders as $name => $path) {
    $exists = is_dir($path);
    $writable = $exists ? is_writable($path) : false;
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td><code>$path</code></td>";
    echo "<td class='" . ($exists ? 'ok' : 'error') . "'>" . ($exists ? '✅ Exists' : '❌ Not Found') . "</td>";
    echo "<td class='" . ($writable ? 'ok' : 'error') . "'>" . ($writable ? '✅ Writable' : '❌ Not Writable') . "</td>";
    echo "</tr>";
}
echo "</table>";

// 2. Cek data di database
echo "<h2>2. Data Publikasi di Database</h2>";

$models = [
    'APB Desa' => \App\Models\APBDesa::class,
    'Realisasi APB' => \App\Models\RealisasiAPB::class,
    'RPJMDES' => \App\Models\RPJMDES::class,
    'RKPD' => \App\Models\RKPD::class,
    'Transparansi' => \App\Models\Transparansi::class,
    'Program Masuk Desa' => \App\Models\ProgramMasukDesa::class,
    'Pembagunan' => \App\Models\Pembagunan::class,
];

foreach ($models as $name => $model) {
    try {
        $items = $model::select('id', 'judul', 'file_url')->get();
        echo "<h3>$name (" . $items->count() . " items)</h3>";
        
        if ($items->count() > 0) {
            echo "<table border='1' cellpadding='8'><tr><th>ID</th><th>Judul</th><th>file_url (DB)</th><th>Full Path</th><th>File Exists?</th><th>Asset URL</th></tr>";
            foreach ($items as $item) {
                $fileUrl = $item->file_url;
                $fullPath = $fileUrl ? public_path($fileUrl) : '-';
                $fileExists = $fileUrl && file_exists($fullPath);
                $assetUrl = $fileUrl ? asset($fileUrl) : '-';
                
                echo "<tr>";
                echo "<td>{$item->id}</td>";
                echo "<td>{$item->judul}</td>";
                echo "<td><code>{$fileUrl}</code></td>";
                echo "<td><code style='font-size:11px;'>{$fullPath}</code></td>";
                echo "<td class='" . ($fileExists ? 'ok' : 'error') . "'>" . ($fileExists ? '✅ YES' : '❌ NO') . "</td>";
                echo "<td><a href='{$assetUrl}' target='_blank'>{$assetUrl}</a></td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } catch (\Exception $e) {
        echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
    }
}

// 3. List file di folder publikasi
echo "<h2>3. File yang Ada di Folder Publikasi</h2>";
$publikasiPath = public_path('storage/publikasi');
if (is_dir($publikasiPath)) {
    $types = ['apb-desa', 'realisasi-apb', 'rpjmdes', 'rkpd', 'transparansi', 'program-masuk-desa', 'pembagunan'];
    foreach ($types as $type) {
        $typePath = $publikasiPath . '/' . $type;
        if (is_dir($typePath)) {
            $files = array_diff(scandir($typePath), ['.', '..']);
            echo "<h4>$type (" . count($files) . " files)</h4>";
            if (count($files) > 0) {
                echo "<ul>";
                foreach ($files as $file) {
                    $fileFullPath = $typePath . '/' . $file;
                    $fileSize = filesize($fileFullPath);
                    echo "<li><code>$file</code> - " . round($fileSize/1024, 2) . " KB</li>";
                }
                echo "</ul>";
            } else {
                echo "<p><em>Folder kosong</em></p>";
            }
        }
    }
}

// 4. Cek Informasi Hukum (yang berfungsi)
echo "<h2>4. Perbandingan dengan Informasi Hukum (yang berfungsi)</h2>";
try {
    $dokumenResmi = \App\Models\InformasiHukum::where('jenis', 'dokumen_resmi')->select('id', 'judul', 'file_dokumen')->take(3)->get();
    echo "<table border='1' cellpadding='8'><tr><th>ID</th><th>Judul</th><th>file_dokumen (DB)</th><th>Full Path</th><th>File Exists?</th></tr>";
    foreach ($dokumenResmi as $item) {
        $fileUrl = $item->file_dokumen;
        $fullPath = $fileUrl ? public_path($fileUrl) : '-';
        $fileExists = $fileUrl && file_exists($fullPath);
        
        echo "<tr>";
        echo "<td>{$item->id}</td>";
        echo "<td>{$item->judul}</td>";
        echo "<td><code>{$fileUrl}</code></td>";
        echo "<td><code style='font-size:11px;'>{$fullPath}</code></td>";
        echo "<td class='" . ($fileExists ? 'ok' : 'error') . "'>" . ($fileExists ? '✅ YES' : '❌ NO') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (\Exception $e) {
    echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr><p><em>Upload file ini ke hosting dan akses via browser untuk melihat diagnosa.</em></p>";
