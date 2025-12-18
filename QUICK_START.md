# Quick Start Guide

## Instalasi Cepat (5 Menit)

### Step 1: Download & Setup (1 menit)
```
1. Download semua file aplikasi
2. Letakkan di folder: C:\xampp\htdocs\akademik (untuk XAMPP)
   atau C:\wamp\www\akademik (untuk WAMP)
3. Pastikan struktur folder sesuai README.md
```

### Step 2: Database (2 menit)
```
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Klik Import atau SQL
3. Upload file db.sql
4. Klik Execute
5. Database selesai!
```

### Step 3: Akses Aplikasi (1 menit)
```
1. Buka browser
2. Ketik: http://localhost/akademik
3. Login dengan akun default
4. Selesai!
```

### Step 4: Ubah Password Default (1 menit)
```
1. Login dengan akun admin
2. Klik Profile → Ubah Password
3. Ganti password untuk keamanan
4. Lakukan untuk semua akun
```

## Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |
| Guru | guru1 | password |
| Siswa | siswa1 | password |

**⚠️ PENTING**: Ubah password ini setelah setup!

## Akses Cepat

### Admin
- Dashboard: http://localhost/akademik/admin
- Manajemen Siswa: http://localhost/akademik/admin/siswa.php
- Manajemen Guru: http://localhost/akademik/admin/guru.php
- Manajemen Mapel: http://localhost/akademik/admin/mapel.php

### Guru
- Dashboard: http://localhost/akademik/guru
- Input Nilai: http://localhost/akademik/guru/nilai.php
- Laporan: http://localhost/akademik/guru/laporan.php

### Siswa
- Dashboard: http://localhost/akademik/siswa
- Lihat Nilai: http://localhost/akademik/siswa/nilai.php
- Lihat Absensi: http://localhost/akademik/siswa/absensi.php

## Menu Utama Fitur

### Admin - Apa yang bisa dilakukan
- ✅ Menambah siswa baru
- ✅ Menambah guru baru
- ✅ Menambah mata pelajaran
- ✅ Membuat kelas
- ✅ Edit data siswa/guru/mapel/kelas
- ✅ Hapus data siswa/guru/mapel/kelas
- ✅ Lihat statistik sistem

### Guru - Apa yang bisa dilakukan
- ✅ Input nilai siswa (Harian, UTS, UAS)
- ✅ Lihat laporan nilai per mata pelajaran
- ✅ Lihat laporan nilai per semester
- ✅ Edit profile pribadi
- ✅ Ubah password

### Siswa - Apa yang bisa dilakukan
- ✅ Lihat nilai akademik semua mata pelajaran
- ✅ Lihat rekapitulasi absensi
- ✅ Lihat detail absensi per tanggal
- ✅ Lihat profile pribadi
- ✅ Ubah password

## Solusi Cepat untuk Error Umum

### "Cannot connect to database"
```
→ Cek apakah MySQL running
→ Cek config/database.php
→ Pastikan database sudah diimport
```

### "Page not found"
```
→ Cek URL sudah benar
→ Pastikan folder struktur sesuai
→ Cek BASE_URL di config/constants.php
```

### "Login gagal"
```
→ Pastikan data default sudah diimport
→ Cek username di database
→ Reset password di phpMyAdmin
```

## Tips Penggunaan

1. **Untuk Admin:**
   - Buat kelas dulu sebelum tambah siswa
   - Buat mapel dulu sebelum guru input nilai
   - Assign guru ke mapel untuk efisiensi

2. **Untuk Guru:**
   - Pastikan mapel sudah assign ke guru
   - Input nilai lebih efisien per kelas
   - Cek laporan sebelum finalisasi

3. **Untuk Siswa:**
   - Lihat nilai secara berkala
   - Monitor absensi untuk tidak alpa
   - Update profile data pribadi

## Dukungan & Bantuan

Jika ada masalah:
1. Cek README.md untuk dokumentasi lengkap
2. Lihat error logs di browser console (F12)
3. Cek file logs di hosting (error_log)
4. Hubungi administrator lokal

---

**Happy Coding! 🚀**
