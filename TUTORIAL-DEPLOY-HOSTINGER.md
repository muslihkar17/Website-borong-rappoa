# TUTORIAL LENGKAP DEPLOY WEBSITE DESA LEKOPANCING KE HOSTINGER

## PERSIAPAN DI LAPTOP (SEBELUM UPLOAD)

### 1. Compress Project
Buka PowerShell di folder project, jalankan:
```powershell
# Compress tanpa vendor, node_modules, database.sqlite
Compress-Archive -Path app,bootstrap,config,database,public,resources,routes,storage,artisan,composer.json,composer.lock,.env.production -DestinationPath website-desa-lekopancing.zip -Force
```

File `website-desa-lekopancing.zip` siap diupload.

---

## LANGKAH 1: BUAT DATABASE DI HOSTINGER

### A. Login ke hPanel Hostinger
1. Buka https://hpanel.hostinger.com
2. Login dengan akun Hostinger Anda
3. Pilih hosting yang aktif

### B. Buat Database MySQL
1. Di hPanel, klik **Websites**
2. Pilih domain Anda (desalekopancingmaros.com)
3. Scroll ke bawah, klik **Databases** → **MySQL Databases**
4. Klik **Create New Database**
5. Isi:
   - Database name: `desa_leko` (otomatis jadi: u875931177_desa_leko)
   - Username: biarkan default atau buat baru
   - Password: buat password kuat
6. Klik **Create**
7. **CATAT INFO INI** (akan dipakai di .env):
   ```
   Database: u875931177_desa_leko
   Username: u875931177_xxxxx
   Password: password_yang_dibuat
   Host: localhost
   ```

---

## LANGKAH 2: UPLOAD FILE PROJECT

### A. Via File Manager (Cara Termudah)
1. Di hPanel, klik **Files** → **File Manager**
2. Masuk ke folder `public_html`
3. **HAPUS semua file default** (index.html, dll)
4. Klik **Upload Files**
5. Pilih file `website-desa-lekopancing.zip`
6. Tunggu sampai selesai upload
7. **Klik kanan** file zip → **Extract**
8. File akan terekstrak ke folder `public_html`

### B. Via FTP (Alternatif)
1. Download FileZilla Client
2. Buka FileZilla, isi:
   - Host: ftp.desalekopancingmaros.com
   - Username: (dari hPanel → FTP Accounts)
   - Password: (password FTP)
   - Port: 21
3. Drag & drop semua file project ke folder `public_html`

---

## LANGKAH 3: SETUP FILE .ENV

### A. Rename & Edit .env
1. Di File Manager, cari file `.env.production`
2. **Klik kanan** → **Rename** → ubah jadi `.env`
3. **Klik kanan** → **Edit**
4. **Ganti 4 baris ini** dengan info database dari Langkah 1:

```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=u875931177_desa_leko    ← Database name dari step 1
DB_USERNAME=u875931177_xxxxx        ← Username dari step 1
DB_PASSWORD=password_anda_disini    ← Password dari step 1
```

5. **Ganti juga:**
```env
APP_URL=https://desalekopancingmaros.com
APP_DEBUG=false
APP_ENV=production
```

6. Klik **Save & Close**

---

## LANGKAH 4: INSTALL COMPOSER & MIGRATE DATABASE

### A. Buka Terminal SSH
1. Di hPanel, klik **Advanced** → **SSH Access**
2. Pastikan SSH aktif (toggle ON)
3. Klik **Open SSH Terminal** (akan buka terminal di browser)
   ATAU gunakan PuTTY/Terminal dengan:
   ```
   Host: desalekopancingmaros.com
   Port: 22
   Username: (dari SSH Access)
   Password: (password hosting)
   ```

### B. Jalankan Command Berikut (SATU PER SATU)

```bash
# 1. Masuk ke folder website
cd domains/gray-cheetah-601724.hostingersite.com/public_html

# 2. Install dependencies Laravel
composer install --no-dev --optimize-autoloader

# 3. Generate application key
php artisan key:generate

# 4. Buat tabel database & isi data awal
php artisan migrate:fresh --seed

# 5. Set permission folder
chmod -R 775 storage bootstrap/cache

# 6. Clear & optimize cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

**Output yang benar:**
- `migrate:fresh --seed` → "3 migrations" + "Seeding database"
- Tidak ada error merah

### C. Verifikasi Database Terisi
```bash
# Cek jumlah data
php artisan tinker --execute="echo 'Admin: ' . App\Models\Admin::count() . PHP_EOL; echo 'Berita: ' . App\Models\Berita::count() . PHP_EOL; echo 'Galeri: ' . App\Models\Galeri::count() . PHP_EOL;"
```

**Output yang benar:**
```
Admin: 1
Berita: 3
Galeri: 9
```

---

## LANGKAH 5: SETUP PUBLIC FOLDER (PENTING!)

### A. Ubah Document Root
1. Di hPanel, klik **Advanced** → **Website settings**
2. Cari **Document root**
3. Ubah dari `/public_html` menjadi `/public_html/public`
4. Klik **Save**

### B. Atau Pindahkan File (Alternatif)
Jika tidak bisa ubah document root, jalankan di Terminal:
```bash
# Pindah semua file dari public ke root
cd domains/gray-cheetah-601724.hostingersite.com/public_html
mv public/* .
mv public/.htaccess .
rm -rf public
```

---

## LANGKAH 6: TEST WEBSITE

### A. Akses Website
Buka browser: `https://desalekopancingmaros.com`

**Harus muncul:**
- Homepage dengan slider
- Menu navigasi (Beranda, Galeri, Berita, dll)
- Footer dengan info desa

**Jika error 500:**
- Cek file `.env` sudah benar
- Jalankan: `php artisan config:clear`
- Cek permission: `chmod -R 775 storage`

### B. Test Login Admin
1. Buka: `https://desalekopancingmaros.com/login`
2. Login dengan:
   - Email: `admin115@kkn.com`
   - Password: `admin12@@Kucing`
3. Harus redirect ke homepage dengan **shield icon** di navbar

### C. Test CRUD Galeri
1. Setelah login, klik **Galeri**
2. Klik **Tambah Foto Baru**
3. Isi form:
   - Judul: Test Upload
   - Deskripsi: Foto percobaan
   - Pilih **Upload File Lokal**
   - Upload gambar dari komputer
4. Klik **Simpan Foto**
5. **Foto harus muncul di galeri!**

### D. Verifikasi di Database
1. hPanel → **Databases** → **phpMyAdmin**
2. Pilih database `u875931177_desa_leko`
3. Klik tabel **galeri**
4. Harus ada data baru yang baru ditambahkan

---

## LANGKAH 7: TROUBLESHOOTING

### Problem: Error 500
**Solusi:**
```bash
php artisan config:clear
php artisan cache:clear
chmod -R 775 storage bootstrap/cache
tail -n 50 storage/logs/laravel.log  # Lihat error detail
```

### Problem: Foto Upload Gagal
**Solusi:**
```bash
# Buat folder storage/galeri jika belum ada
mkdir -p public/storage/galeri
chmod -R 775 public/storage
```

### Problem: Database Connection Failed
**Solusi:**
1. Cek file `.env` → DB_* sudah benar?
2. Test koneksi:
```bash
php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database connected!';"
```

### Problem: CSS/JS Tidak Load
**Solusi:**
1. Pastikan document root = `/public_html/public`
2. Atau jalankan: `php artisan storage:link`

---

## LANGKAH 8: MAINTENANCE RUTIN

### Update Data dari Lokal ke Server
Jika Anda develop di laptop lalu mau sync ke server:

**Di Laptop:**
```bash
php artisan db:seed --class=ExportSeeder
```
Hasilkan: `database/export-data.sql`

**Upload ke Hostinger:**
1. Upload file SQL via File Manager
2. Terminal: `mysql -u username -p database < export-data.sql`
3. ATAU via phpMyAdmin → Import

### Backup Database
```bash
# Di Terminal Hostinger
mysqldump -u username -p database_name > backup-$(date +%Y%m%d).sql
```

### Clear Cache
```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
```

---

## CHECKLIST AKHIR

✅ **Database MySQL dibuat di Hostinger**
✅ **File project diupload ke public_html**
✅ **File .env disetup dengan kredensial MySQL**
✅ **composer install berhasil**
✅ **php artisan migrate:fresh --seed berhasil**
✅ **Document root diubah ke /public_html/public**
✅ **Website bisa diakses tanpa error**
✅ **Login admin berhasil (admin115@kkn.com)**
✅ **CRUD galeri & berita berfungsi**
✅ **Data tersimpan di database MySQL**

---

## KONTAK & KREDENSIAL

**Website URL:** https://desalekopancingmaros.com
**Admin Login:** https://desalekopancingmaros.com/login

**Admin Credentials:**
- Email: admin115@kkn.com
- Password: admin12@@Kucing

**Database Info:**
- Connection: MySQL
- Host: localhost
- Database: u875931177_desa_leko
- Username: (lihat di hPanel)
- Password: (yang Anda buat)

**Session Timeout:** 1 jam idle = auto logout

---

## SELESAI! 🎉

Website Desa Lekopancing sudah live di Hostinger!

Untuk custom domain (misal: desalekopancing.com):
1. Beli domain
2. Point nameserver ke Hostinger
3. Update APP_URL di .env
4. Jalankan: php artisan config:cache
