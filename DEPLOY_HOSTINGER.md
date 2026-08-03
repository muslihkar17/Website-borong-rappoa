# 📦 Panduan Deploy Website Desa Lekopancing ke Hostinger

## Persiapan Sebelum Upload

### 1. Setup Database MySQL di cPanel Hostinger

1. Login ke **cPanel Hostinger**
2. Cari menu **MySQL Database** atau **Database**
3. Buat database baru:
   - Nama database: `u123456789_desa` (contoh)
   - Klik **Create Database**
4. Buat user database:
   - Username: `u123456789_admin` (contoh)
   - Password: Buat password kuat
   - Klik **Create User**
5. Tambahkan user ke database:
   - Pilih user yang baru dibuat
   - Pilih database yang baru dibuat
   - Centang **All Privileges**
   - Klik **Add**
6. **CATAT** informasi ini:
   ```
   DB_HOST: localhost
   DB_PORT: 3306
   DB_DATABASE: u123456789_desa
   DB_USERNAME: u123456789_admin
   DB_PASSWORD: (password yang dibuat)
   ```

---

## Cara Upload ke Hostinger

### Metode 1: Via File Manager cPanel (Paling Mudah)

1. **Compress Project**
   - Di Windows, jalankan script `compress-for-hostinger.ps1`
   - Atau manual: zip seluruh folder KECUALI:
     - `node_modules/`
     - `vendor/`
     - `database/database.sqlite`
     - `.env`

2. **Upload ke Hostinger**
   - Login cPanel → **File Manager**
   - Masuk ke folder `public_html/`
   - Klik **Upload**
   - Upload file ZIP yang sudah dibuat
   - Klik kanan file ZIP → **Extract**
   - Hapus file ZIP setelah extract

3. **Setup File .env**
   - Di File Manager, buka file `.env.hostinger`
   - Edit isi file dengan data database dari langkah 1
   - Rename file menjadi `.env`

4. **Set Permissions**
   - Folder `storage/` → Permission: **775**
   - Folder `bootstrap/cache/` → Permission: **775**

5. **Install Dependencies**
   - Buka **Terminal SSH** di cPanel
   - Jalankan perintah:
   ```bash
   cd public_html
   composer install --optimize-autoloader --no-dev
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. **Setup Document Root**
   - Di cPanel, cari **Domains** atau **Website Settings**
   - Set Document Root ke: `public_html/public`
   - Atau buat symlink:
   ```bash
   mv public_html htdocs_old
   ln -s public_html/public public_html
   ```

---

### Metode 2: Via FTP (Filezilla)

1. **Download & Install FileZilla**
2. **Connect ke Server**
   - Host: (dari email Hostinger)
   - Username: (dari email Hostinger)
   - Password: (dari email Hostinger)
   - Port: 21
3. **Upload Semua File** kecuali yang disebutkan di Metode 1
4. Lanjutkan langkah 3-6 dari Metode 1

---

### Metode 3: Via Git (Paling Profesional)

1. **Push ke GitHub**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin https://github.com/username/repo.git
   git push -u origin main
   ```

2. **Clone di Hostinger**
   - Via Terminal SSH:
   ```bash
   cd public_html
   git clone https://github.com/username/repo.git .
   ```

3. Lanjutkan langkah 3-6 dari Metode 1

---

## Setelah Deploy

### Test Website
- Buka domain Anda di browser
- Test semua halaman:
  - ✅ Beranda
  - ✅ Galeri
  - ✅ Berita
  - ✅ Struktur Organisasi
  - ✅ Kontak

### Login Admin
- URL: `https://domain-anda.com/login`
- Email: `admin115@kkn.com`
- Password: `admin12@@Kucing`

### Test CRUD
- ✅ Tambah berita
- ✅ Edit berita
- ✅ Hapus berita
- ✅ Tambah foto galeri (URL & Upload)
- ✅ Hapus foto galeri

---

## Troubleshooting

### Error 500
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
chmod -R 775 storage bootstrap/cache
```

### Error "Key not found"
```bash
php artisan key:generate
```

### Error Database Connection
- Cek file `.env` apakah sudah benar
- Cek apakah user database sudah ditambahkan ke database

### Upload Foto Tidak Bisa
```bash
php artisan storage:link
chmod -R 775 storage/app/public
chmod -R 775 public/storage
```

### CSS/JS Tidak Load
- Cek `APP_URL` di `.env` sudah sesuai domain
- Jalankan: `php artisan config:cache`

---

## Backup Database

### Export Database
```bash
mysqldump -u username -p database_name > backup.sql
```

### Import Database
```bash
mysql -u username -p database_name < backup.sql
```

---

## Maintenance Mode

### Aktifkan
```bash
php artisan down
```

### Nonaktifkan
```bash
php artisan up
```

---

## Update Website di Kemudian Hari

### Via Git
```bash
cd public_html
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Via FTP
1. Upload file yang berubah
2. Jalankan cache commands

---

## Kontak Support
- Hostinger Support: https://www.hostinger.com/contact
- Laravel Docs: https://laravel.com/docs
