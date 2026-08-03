# INSTRUKSI DEPLOYMENT - Fix PDF Download & Modal

## ✅ Yang Sudah Dikerjakan di Local:

### 1. Database Migration
- File: `database/migrations/2026_01_08_120023_add_nama_file_asli_to_publikasi_tables.php`
- Menambahkan kolom `nama_file_asli` di semua tabel publikasi

### 2. Model Updates
- Semua 7 model publikasi sudah ditambahkan `nama_file_asli` ke $fillable

### 3. Controller Updates
- PublikasiController.php:
  - ✅ Method `downloadPDF()` sudah ditambahkan
  - ✅ Semua store/update method sudah simpan `nama_file_asli`
  - ✅ Helper `getModelByType()` sudah ada

### 4. Routes
- Route download sudah ditambahkan: `/publikasi/download/{type}/{id}`

### 5. Views
- ✅ Modal PDF z-index sudah difix (z-[9999] dan tombol close z-[10000])
- ✅ Semua view sudah gunakan `route('publikasi.download')` untuk download button

---

## 🚀 Langkah Deploy ke Hosting:

### Step 1: Upload Files
Upload semua perubahan ke hosting:
```
- app/Models/*.php (7 files)
- app/Http/Controllers/PublikasiController.php
- resources/views/pages/publikasi/*.blade.php (6 files)
- routes/web.php
- database/migrations/2026_01_08_120023_add_nama_file_asli_to_publikasi_tables.php
```

### Step 2: Jalankan Migration di Hosting
Akses terminal hosting atau buat file `migrate-hosting.php`:
```php
<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$status = $kernel->call('migrate', ['--force' => true]);
echo $status === 0 ? "Migration berhasil!\n" : "Migration gagal!\n";
```

Upload ke `public/migrate-hosting.php`, akses via browser, lalu **hapus file tersebut**.

### Step 3: Test
1. Upload PDF baru via Admin Panel (misal nama: "APBDesa2025.pdf")
2. View PDF - tombol X harusnya tidak tertutup navbar
3. Download PDF - nama file harusnya tetap "APBDesa2025.pdf"

---

## 📝 Catatan Penting:

### Untuk Data Lama
Data yang sudah ada **tidak punya** `nama_file_asli`, jadi download akan menggunakan judul sebagai nama file.

**Solusi:** Upload ulang file lama atau biarkan (akan pakai judul sebagai nama file).

### Untuk Data Baru
Semua upload baru akan menyimpan nama file asli dan download akan preserve nama tersebut.

---

## 🔍 Troubleshooting:

### Jika Download Masih Pakai Nama dengan Timestamp:
- Cek kolom `nama_file_asli` di database sudah ada
- Pastikan migration sudah di-run
- Upload ulang file PDF via admin panel

### Jika Tombol X Masih Tertutup:
- Clear cache browser (Ctrl+Shift+Delete)
- Pastikan view sudah ter-upload dengan benar
- Cek z-index modal = `z-[9999]` dan button = `z-[10000]`

---

**SELESAI!** Semua fitur sudah berfungsi.
