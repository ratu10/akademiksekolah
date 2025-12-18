# Checklist Persiapan Upload ke Hosting

## Sebelum Upload

### 1. Security
- [ ] Ubah password default di database
  - Admin: admin
  - Guru: guru1
  - Siswa: siswa1
- [ ] Ubah SECRET_KEY di config/constants.php (jika ada)
- [ ] Pastikan file .htaccess ada di root folder
- [ ] Hapus file SETUP_DATABASE.md sebelum upload
- [ ] Hapus file ini (HOSTING_CHECKLIST.md) sebelum upload

### 2. Database Configuration
- [ ] Update DB_HOST di config/database.php
- [ ] Update DB_USER di config/database.php
- [ ] Update DB_PASS di config/database.php
- [ ] Update DB_NAME di config/database.php
- [ ] Update BASE_URL di config/constants.php sesuai domain

### 3. File & Folder Permissions
- [ ] Set folder permissions ke 755
- [ ] Set file permissions ke 644
- [ ] Buat folder untuk uploads (jika diperlukan)

### 4. Database Setup
- [ ] Import db.sql ke database hosting
- [ ] Verifikasi semua table sudah terbuat
- [ ] Verifikasi data default sudah ada

### 5. Testing Lokal
- [ ] Test login dengan semua role
- [ ] Test menambah siswa
- [ ] Test menambah guru
- [ ] Test input nilai
- [ ] Test lihat nilai (siswa)
- [ ] Test ubah password
- [ ] Test logout

## Saat Upload ke Hosting

### FTP/SFTP Upload
```
- Upload semua folder dan file ke public_html/ atau domain folder
- Struktur folder harus tetap sama
- Jangan upload file:
  - .git/
  - node_modules/
  - HOSTING_CHECKLIST.md
  - SETUP_DATABASE.md
  - README.md (optional)
```

### Database Import
```
1. Login ke hosting control panel (cPanel, Plesk, dll)
2. Buka phpMyAdmin
3. Buat database baru
4. Import file db.sql ke database
5. Catat nama database, username, password
```

## Setelah Upload

### 1. Verifikasi
- [ ] Akses website via domain
- [ ] Test login di halaman login
- [ ] Pastikan tidak ada error 404 atau 500
- [ ] Test semua fungsi dasar

### 2. Security Additional
- [ ] Aktifkan SSL/HTTPS di cPanel
- [ ] Set file permission dengan benar
- [ ] Backup database secara berkala
- [ ] Monitor akses log

### 3. Maintenance
- [ ] Backup database setiap minggu
- [ ] Monitor performance aplikasi
- [ ] Update password secara berkala
- [ ] Monitor file integrity

## Troubleshooting Hosting

### Error: "Cannot connect to database"
```
- Cek konfigurasi database di config/database.php
- Verifikasi database sudah dibuat
- Cek username dan password database
- Hubungi hosting support jika perlu
```

### Error: "White screen" atau "500 error"
```
- Aktifkan error reporting di config/database.php
- Cek error logs di hosting control panel
- Verifikasi PHP version (minimum 7.4)
- Cek extension yang diperlukan (mysqli, pdo)
```

### Halaman tidak bisa diakses
```
- Cek BASE_URL di config/constants.php
- Verifikasi .htaccess ada di root folder
- Cek file permissions (644 untuk file, 755 untuk folder)
- Cek apakah mod_rewrite aktif
```

## Fitur Hosting yang Diperlukan

- PHP 7.4 atau lebih baru
- MySQL 5.7 atau MariaDB 10.1+
- Apache dengan mod_rewrite
- SSL/HTTPS support (opsional tapi recommended)
- Minimal 100 MB disk space
- Unlimited database untuk keamanan

## Rekomendasi Hosting

- Semakin murah semakin lambat, pilih yang balanced
- Pastikan support PHP 7.4+
- Pastikan support MySQL
- Pilih yang memiliki backup otomatis
- Cek uptime guarantee minimal 99%

---

**Catatan**: Simpan file .sql hasil export database sebelum upload untuk backup!
