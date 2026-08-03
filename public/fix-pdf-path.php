<?php
/**
 * Fix Path file_url Publikasi
 * Jalankan di hosting untuk memperbaiki path yang salah
 * HAPUS FILE INI SETELAH SELESAI!
 */

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle($request = Illuminate\Http\Request::capture());

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Fix PDF Path</title></head><body>";
echo "<h1>🔧 Fix Path file_url Publikasi</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;} .ok{color:green;} .error{color:red;} .warning{color:orange;} pre{background:#f5f5f5;padding:10px;border-radius:5px;}</style>";

// Mapping model dan folder
$models = [
    'APB Desa' => ['class' => \App\Models\APBDesa::class, 'folder' => 'apb-desa'],
    'Realisasi APB' => ['class' => \App\Models\RealisasiAPB::class, 'folder' => 'realisasi-apb'],
    'RPJMDES' => ['class' => \App\Models\RPJMDES::class, 'folder' => 'rpjmdes'],
    'RKPD' => ['class' => \App\Models\RKPD::class, 'folder' => 'rkpd'],
    'Transparansi' => ['class' => \App\Models\Transparansi::class, 'folder' => 'transparansi'],
    'Program Masuk Desa' => ['class' => \App\Models\ProgramMasukDesa::class, 'folder' => 'program-masuk-desa'],
    'Pembagunan' => ['class' => \App\Models\Pembagunan::class, 'folder' => 'pembagunan'],
];

$fixed = 0;
$notFound = 0;
$alreadyOk = 0;

// Pastikan folder ada
$baseDir = public_path('storage/publikasi');
if (!is_dir($baseDir)) {
    mkdir($baseDir, 0755, true);
    echo "<p class='ok'>Created: $baseDir</p>";
}

foreach ($models as $name => $config) {
    echo "<h2>$name</h2>";
    
    // Pastikan subfolder ada
    $subDir = $baseDir . '/' . $config['folder'];
    if (!is_dir($subDir)) {
        mkdir($subDir, 0755, true);
        echo "<p class='ok'>Created folder: {$config['folder']}</p>";
    }
    
    try {
        $items = $config['class']::all();
        
        if ($items->count() == 0) {
            echo "<p><em>Tidak ada data</em></p>";
            continue;
        }
        
        foreach ($items as $item) {
            $fileUrl = $item->file_url;
            
            if (!$fileUrl) {
                echo "<p>ID {$item->id}: <em>Tidak ada file</em></p>";
                continue;
            }
            
            // Normalisasi path: hapus slash di depan
            $normalizedPath = ltrim($fileUrl, '/');
            
            // Cek apakah file ada dengan path yang sudah dinormalisasi
            $currentPath = public_path($normalizedPath);
            $fileExists = file_exists($currentPath);
            
            echo "<p>ID {$item->id} ({$item->judul}): ";
            echo "<br>DB Path: <code>$fileUrl</code>";
            
            if ($fileExists) {
                // File ada, pastikan path di DB sudah benar (tanpa slash di depan)
                if ($fileUrl !== $normalizedPath) {
                    $item->file_url = $normalizedPath;
                    $item->save();
                    echo "<br><span class='warning'>⚠️ Path difix dari /$normalizedPath → $normalizedPath</span>";
                    $fixed++;
                } else {
                    echo "<br><span class='ok'>✅ OK - File ada</span>";
                    $alreadyOk++;
                }
            } else {
                echo "<br><span class='error'>❌ File tidak ditemukan di: $currentPath</span>";
                
                // Coba cari di lokasi lain
                $filename = basename($fileUrl);
                $possibleLocations = [
                    // Di storage/app/public
                    storage_path('app/public/publikasi/' . $config['folder'] . '/' . $filename),
                    storage_path('app/public/' . $config['folder'] . '/' . $filename),
                    storage_path('app/public/' . $filename),
                    // Di public langsung
                    public_path($config['folder'] . '/' . $filename),
                    public_path($filename),
                ];
                
                $foundAt = null;
                foreach ($possibleLocations as $loc) {
                    if (file_exists($loc)) {
                        $foundAt = $loc;
                        break;
                    }
                }
                
                if ($foundAt) {
                    echo "<br><span class='warning'>⚠️ Ditemukan di: $foundAt</span>";
                    
                    // Copy ke lokasi yang benar
                    $correctPath = $subDir . '/' . $filename;
                    copy($foundAt, $correctPath);
                    
                    // Update database
                    $newFileUrl = 'storage/publikasi/' . $config['folder'] . '/' . $filename;
                    $item->file_url = $newFileUrl;
                    $item->save();
                    
                    echo "<br><span class='ok'>✅ Dicopy ke: $correctPath</span>";
                    echo "<br><span class='ok'>✅ DB diupdate ke: $newFileUrl</span>";
                    $fixed++;
                } else {
                    echo "<br><span class='error'>❌ File tidak ditemukan di manapun. Perlu upload ulang via admin.</span>";
                    $notFound++;
                }
            }
            
            echo "</p>";
        }
    } catch (\Exception $e) {
        echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<h2>📊 Ringkasan</h2>";
echo "<p class='ok'>✅ Sudah OK: $alreadyOk</p>";
echo "<p class='warning'>⚠️ Fixed: $fixed</p>";
echo "<p class='error'>❌ Not Found (perlu upload ulang): $notFound</p>";

echo "<hr>";
echo "<h2>📝 Langkah Selanjutnya</h2>";
echo "<ol>";
echo "<li>Jika ada file yang <strong>Not Found</strong>, upload ulang file PDF melalui Admin Panel</li>";
echo "<li>Setelah selesai, <strong>HAPUS file ini</strong> dari hosting!</li>";
echo "<li>Akses halaman publikasi untuk test</li>";
echo "</ol>";

echo "<hr>";
echo "<p><strong>⚠️ HAPUS FILE INI SETELAH SELESAI!</strong></p>";
echo "</body></html>";
