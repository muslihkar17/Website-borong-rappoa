# 🌐 PANDUAN DEPLOYMENT WEBSITE DESA LEKOPANCING KE HOSTINGER

## 📋 PERSIAPAN SEBELUM DEPLOYMENT

### 1. File yang Sudah Dibuat
✅ **routes/web.php** - Routing untuk halaman utama
✅ **app/Http/Controllers/DesaController.php** - Controller dengan data desa
✅ **resources/views/welcome.blade.php** - Tampilan website lengkap dengan Tailwind CSS CDN
✅ **.htaccess** (root) - Redirect ke folder public
✅ **public/.htaccess** - Sudah ada dari Laravel

---

## 🚀 LANGKAH-LANGKAH DEPLOYMENT KE HOSTINGER

### LANGKAH 1: Persiapan File di Local

1. **Optimize Laravel untuk Production**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Zip semua file project** (kecuali folder node_modules jika ada)

### LANGKAH 2: Upload ke Hostinger

1. Login ke **Hostinger Control Panel (hPanel)**
2. Buka **File Manager**
3. Masuk ke folder **public_html**
4. **Hapus semua file default** di public_html (jika ada)
5. **Upload file zip** project Laravel Anda
6. **Extract** file zip tersebut
7. Pastikan struktur folder seperti ini di public_html:
   ```
   public_html/
   ├── .htaccess (file redirect ke public)
   ├── app/
   ├── bootstrap/
   ├── config/
   ├── database/
   ├── public/
   ├── resources/
   ├── routes/
   ├── storage/
   ├── vendor/
   ├── artisan
   ├── composer.json
   └── ...
   ```

### LANGKAH 3: Konfigurasi File .env untuk Production

1. Di **File Manager**, buka file **.env** di root project
2. Edit dengan pengaturan berikut:

```env
APP_NAME="Desa Lekopancing"
APP_ENV=production
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
APP_DEBUG=false
APP_URL=https://domainanda.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=username_database_anda
DB_PASSWORD=password_database_anda

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Matikan semua service yang tidak dipakai
MAIL_MAILER=log
```

**⚠️ PENTING:**
- `APP_ENV` harus diset ke `production`
- `APP_DEBUG` harus diset ke `false` untuk keamanan
- `APP_URL` ganti dengan domain Anda yang sebenarnya
- `APP_KEY` akan di-generate otomatis (lihat langkah berikutnya)

### LANGKAH 4: Generate Application Key

1. Di Hostinger hPanel, buka **Terminal** atau gunakan **SSH**
2. Masuk ke direktori project:
   ```bash
   cd public_html
   ```
3. Generate APP_KEY:
   ```bash
   php artisan key:generate
   ```

### LANGKAH 5: Set Permission Folder Storage dan Bootstrap/Cache

Jalankan command ini di Terminal Hostinger:

```bash
cd public_html
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

Atau melalui File Manager:
- Klik kanan folder **storage** → Permissions → Set ke **775**
- Klik kanan folder **bootstrap/cache** → Permissions → Set ke **775**

### LANGKAH 6: Konfigurasi Database (Opsional)

**Jika website Anda memerlukan database:**

1. Buat database di Hostinger:
   - Buka **MySQL Databases** di hPanel
   - Buat database baru
   - Buat user database
   - Catat: nama database, username, password

2. Update file **.env** dengan kredensial database

3. Jalankan migration (jika ada):
   ```bash
   php artisan migrate --force
   ```

**Catatan:** Website Desa Lekopancing yang sudah dibuat **TIDAK MEMERLUKAN DATABASE** karena data sudah hardcoded di Controller.

### LANGKAH 7: Clear Cache

Di Terminal Hostinger, jalankan:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Kemudian optimize lagi
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### LANGKAH 8: Testing Website

1. Buka browser dan akses domain Anda
2. Pastikan website tampil dengan sempurna
3. Test semua menu navigasi (Beranda, Profil, Wilayah, Potensi, Kontak)
4. Test responsive di mobile
5. Test smooth scrolling

---

## 🔧 TROUBLESHOOTING UMUM

### Error 500 - Internal Server Error

**Solusi:**
1. Cek file **.env** sudah benar
2. Pastikan APP_KEY sudah di-generate
3. Cek permission folder storage dan bootstrap/cache (harus 775)
4. Set `APP_DEBUG=true` sementara untuk lihat error detail, lalu kembalikan ke `false`

### Error 404 - Page Not Found

**Solusi:**
1. Pastikan file **.htaccess** di root (public_html) sudah ada
2. Pastikan file **public/.htaccess** sudah ada
3. Cek mod_rewrite Apache sudah aktif (biasanya sudah default di Hostinger)

### CSS/JavaScript Tidak Load

**Solusi:**
1. Cek APP_URL di .env sudah benar (https, bukan http)
2. Clear browser cache
3. Karena menggunakan CDN Tailwind, pastikan koneksi internet aktif

### Website Blank/Putih

**Solusi:**
1. Generate ulang APP_KEY: `php artisan key:generate`
2. Clear semua cache
3. Cek log error di `storage/logs/laravel.log`

---

## 📱 VERIFIKASI RESPONSIVE & SEO

### Test Responsive:
1. Buka di mobile browser
2. Test semua menu berfungsi
3. Test mobile menu hamburger
4. Pastikan tidak ada horizontal scroll

### Test SEO:
1. View Page Source - pastikan meta tags ada
2. Test di Google PageSpeed Insights
3. Test di Google Mobile-Friendly Test

---

## 🔐 KEAMANAN PRODUCTION

### Checklist Keamanan:
- [x] `APP_DEBUG=false` di .env
- [x] `APP_ENV=production` di .env
- [x] File `.env` tidak bisa diakses public (sudah protect oleh Laravel)
- [x] Folder storage permission 775 (bukan 777)
- [x] SSL Certificate aktif (HTTPS)

---

## 📞 SUPPORT

Jika mengalami kendala:
1. Cek file log di: `storage/logs/laravel.log`
2. Hubungi support Hostinger untuk masalah server
3. Pastikan PHP version minimal 8.1 (cek di hPanel)

---

## ✅ CHECKLIST SETELAH DEPLOYMENT

- [ ] Website bisa diakses via domain
- [ ] Semua halaman (Beranda, Profil, Wilayah, Potensi, Kontak) berfungsi
- [ ] Smooth scrolling bekerja
- [ ] Mobile menu berfungsi
- [ ] Responsive di mobile
- [ ] Scroll to top button muncul
- [ ] Social media links bekerja
- [ ] Footer menampilkan tahun otomatis
- [ ] SSL/HTTPS aktif
- [ ] Meta SEO terdeteksi

---

## 🎉 SELESAI!

Website Desa Lekopancing Anda sekarang sudah live dan siap digunakan!

**URL Website:** https://domainanda.com

---

**Dibuat dengan ❤️ untuk Desa Lekopancing, Kec. Tanralili, Kab. Maros**
