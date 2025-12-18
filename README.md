# Sistem Informasi Akademik Sekolah

Aplikasi web berbasis PHP dan MySQL untuk mengelola data akademik sekolah.

## Fitur Utama

### Admin
- Dashboard dengan statistik lengkap
- Manajemen Siswa (CRUD)
- Manajemen Guru (CRUD)
- Manajemen Mata Pelajaran
- Manajemen Kelas
- Manajemen User

### Guru
- Dashboard Guru
- Input Nilai (Harian, UTS, UAS)
- Perhitungan Nilai Akhir Otomatis
- Laporan Nilai Siswa
- Manajemen Absensi

### Siswa
- Dashboard Siswa
- Lihat Nilai Akademik
- Lihat Data Absensi
- Lihat Profil

## Persyaratan Sistem

- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Apache Web Server
- Browser modern (Chrome, Firefox, Edge, dll)

## Instalasi

### 1. Download File
- Download semua file aplikasi dan letakkan di folder `akademik` di root web server Anda
  - Untuk XAMPP: `C:\xampp\htdocs\akademik`
  - Untuk WAMP: `C:\wamp\www\akademik`

### 2. Setup Database
- Buka phpMyAdmin (http://localhost/phpmyadmin)
- Buat database baru atau import file `db.sql`
- Jalankan query dari file `db.sql` untuk membuat semua tabel

### 3. Konfigurasi Database
- Edit file `config/database.php`
- Sesuaikan konfigurasi dengan database Anda:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'root');
  define('DB_PASS', '');
  define('DB_NAME', 'akademik_sekolah');
  ```

### 4. Akses Aplikasi
- Buka browser dan akses: `http://localhost/akademik`
- Login dengan akun default:
  - **Admin**: username: `admin`, password: `password`
  - **Guru**: username: `guru1`, password: `password`
  - **Siswa**: username: `siswa1`, password: `password`

## Struktur Folder

```
akademik/
├── config/              # File konfigurasi
│   ├── database.php     # Koneksi database
│   └── constants.php    # Konstanta aplikasi
├── includes/            # Include files
│   ├── functions.php    # Fungsi umum
│   ├── header.php       # Template header
│   └── footer.php       # Template footer
├── admin/               # Modul admin
│   ├── index.php        # Dashboard admin
│   ├── siswa.php        # Manajemen siswa
│   ├── guru.php         # Manajemen guru
│   ├── mapel.php        # Manajemen mapel
│   └── kelas.php        # Manajemen kelas
├── guru/                # Modul guru
│   ├── index.php        # Dashboard guru
│   ├── nilai.php        # Input nilai
│   └── laporan.php      # Laporan nilai
├── siswa/               # Modul siswa
│   ├── index.php        # Dashboard siswa
│   ├── nilai.php        # Lihat nilai
│   └── absensi.php      # Lihat absensi
├── assets/              # Asset statis
│   ├── css/style.css    # Stylesheet custom
│   └── js/script.js     # JavaScript custom
├── login.php            # Halaman login
├── logout.php           # Proses logout
├── index.php            # Halaman home
├── profile.php          # Halaman profile
├── change-password.php  # Ubah password
└── db.sql               # File database
```

## Penjelasan Database

### Tabel Users
Menyimpan data user untuk login sistem

### Tabel Siswa
Menyimpan data siswa dengan informasi pribadi

### Tabel Guru
Menyimpan data guru dengan informasi pribadi

### Tabel Kelas
Menyimpan data kelas dan wali kelas

### Tabel Mapel
Menyimpan data mata pelajaran

### Tabel Nilai
Menyimpan data nilai siswa (Harian, UTS, UAS, Akhir)

### Tabel Absensi
Menyimpan data kehadiran siswa

### Tabel Tahun Ajaran
Menyimpan data tahun ajaran

## Fitur Keamanan

- Password di-hash menggunakan bcrypt
- Session management untuk authentikasi user
- Role-based access control (Admin, Guru, Siswa)
- Escape string untuk mencegah SQL injection
- CSRF protection (dapat ditambahkan)

## Cara Menggunakan

### Login
1. Akses halaman login di `http://localhost/akademik/login.php`
2. Masukkan username dan password
3. Akan diarahkan ke dashboard sesuai role

### Admin - Menambah Siswa
1. Klik menu "Manajemen Siswa"
2. Isi form dengan data siswa lengkap
3. Klik tombol "Simpan"

### Admin - Menambah Guru
1. Klik menu "Manajemen Guru"
2. Isi form dengan data guru lengkap
3. Klik tombol "Simpan"

### Admin - Menambah Mata Pelajaran
1. Klik menu "Manajemen Mapel"
2. Isi nama dan kode mapel
3. Pilih guru pengampu
4. Klik tombol "Simpan"

### Guru - Input Nilai
1. Masuk ke dashboard guru
2. Klik "Input Nilai"
3. Pilih mata pelajaran dan siswa
4. Masukkan nilai (Harian, UTS, UAS)
5. Nilai akhir akan otomatis terhitung
6. Klik "Simpan"

### Siswa - Lihat Nilai
1. Masuk ke dashboard siswa
2. Klik "Lihat Nilai"
3. Akan menampilkan semua nilai akademik

## Catatan Penting untuk Hosting

Sebelum upload ke hosting:

1. **Ubah kredensial database** di `config/database.php`
2. **Ubah BASE_URL** di `config/constants.php` sesuai domain Anda
3. **Pastikan file permission** sudah benar (644 untuk file, 755 untuk folder)
4. **Buat backup database** secara berkala
5. **Aktifkan SSL** untuk koneksi yang lebih aman

## Troubleshooting

### Error: Cannot connect to database
- Pastikan MySQL sudah running
- Cek konfigurasi database di `config/database.php`
- Cek username dan password database

### Error: Page not found
- Pastikan folder struktur sudah benar
- Cek BASE_URL di `config/constants.php`

### Login gagal
- Pastikan database sudah diimport dengan benar
- Pastikan user sudah ada di tabel users

## Update dan Maintenance

Untuk menambah fitur baru atau memodifikasi:

1. Buat file baru di folder yang sesuai
2. Import file `config/database.php` dan `config/constants.php`
3. Import file `includes/functions.php`
4. Gunakan fungsi-fungsi yang sudah ada

## Support dan Bantuan

Jika ada pertanyaan atau masalah, silakan hubungi administrator atau developer.

## License

Bebas digunakan untuk keperluan pendidikan dan non-komersial.

---

**Dibuat dengan ❤️ untuk sekolah Indonesia**
