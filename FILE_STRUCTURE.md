# File Structure & Daftar File

## Struktur Lengkap Aplikasi

```
akademik/
│
├── README.md                          ← Dokumentasi Utama (BACA INI DULU!)
├── QUICK_START.md                     ← Panduan Instalasi Cepat
├── SETUP_DATABASE.md                  ← Cara Setup Database
├── HOSTING_CHECKLIST.md               ← Checklist Sebelum Upload Hosting
├── REQUIREMENTS.md                    ← Requirement Sistem
├── DOKUMENTASI_API.md                 ← Dokumentasi Fungsi & API
├── .htaccess                          ← Konfigurasi Apache (Security)
├── db.sql                             ← Database SQL
│
├── config/
│   ├── database.php                   ← Konfigurasi Database
│   └── constants.php                  ← Konstanta Aplikasi
│
├── includes/
│   ├── functions.php                  ← Fungsi Umum & Helper
│   ├── header.php                     ← Template Header
│   └── footer.php                     ← Template Footer
│
├── admin/
│   ├── index.php                      ← Dashboard Admin
│   ├── siswa.php                      ← Manajemen Siswa
│   ├── edit-siswa.php                 ← Edit Siswa
│   ├── guru.php                       ← Manajemen Guru
│   ├── edit-guru.php                  ← Edit Guru
│   ├── mapel.php                      ← Manajemen Mata Pelajaran
│   ├── edit-mapel.php                 ← Edit Mapel
│   ├── kelas.php                      ← Manajemen Kelas
│   └── edit-kelas.php                 ← Edit Kelas
│
├── guru/
│   ├── index.php                      ← Dashboard Guru
│   ├── nilai.php                      ← Input Nilai
│   ├── get_siswa.php                  ← API Get Siswa (AJAX)
│   ├── laporan.php                    ← Laporan Nilai
│   └── absensi.php                    ← Input Absensi
│
├── siswa/
│   ├── index.php                      ← Dashboard Siswa
│   ├── nilai.php                      ← Lihat Nilai
│   └── absensi.php                    ← Lihat Absensi
│
├── assets/
│   ├── css/
│   │   └── style.css                  ← Custom CSS Styles
│   └── js/
│       └── script.js                  ← Custom JavaScript
│
├── login.php                          ← Halaman Login
├── logout.php                         ← Proses Logout
├── index.php                          ← Halaman Home
├── profile.php                        ← Profile User
└── change-password.php                ← Ubah Password
```

## Daftar File Penting

### Dokumentasi (Baca Terlebih Dahulu)
| File | Deskripsi |
|------|-----------|
| README.md | Dokumentasi lengkap aplikasi |
| QUICK_START.md | Panduan instalasi cepat |
| SETUP_DATABASE.md | Cara import database |
| REQUIREMENTS.md | Requirement sistem & hosting |

### Konfigurasi
| File | Deskripsi | Perlu Edit |
|------|-----------|-----------|
| config/database.php | Koneksi database | ✅ Ya |
| config/constants.php | Konstanta aplikasi | ✅ Ya (BASE_URL) |
| .htaccess | Apache security | Tidak |

### Core System
| File | Deskripsi |
|------|-----------|
| includes/functions.php | Fungsi helper & utilities |
| includes/header.php | Template header |
| includes/footer.php | Template footer |

### Authentication
| File | Deskripsi |
|------|-----------|
| login.php | Halaman login |
| logout.php | Proses logout |
| profile.php | Profile user |
| change-password.php | Ubah password |

### Admin Module (admin/)
| File | Fitur |
|------|-------|
| index.php | Dashboard + statistik |
| siswa.php | Daftar & tambah siswa |
| edit-siswa.php | Edit data siswa |
| guru.php | Daftar & tambah guru |
| edit-guru.php | Edit data guru |
| mapel.php | Daftar & tambah mapel |
| edit-mapel.php | Edit data mapel |
| kelas.php | Daftar & tambah kelas |
| edit-kelas.php | Edit data kelas |

### Guru Module (guru/)
| File | Fitur |
|------|-------|
| index.php | Dashboard guru |
| nilai.php | Form input nilai |
| get_siswa.php | AJAX get daftar siswa |
| laporan.php | Laporan nilai |
| absensi.php | Form input absensi |

### Siswa Module (siswa/)
| File | Fitur |
|------|-------|
| index.php | Dashboard siswa |
| nilai.php | Lihat nilai akademik |
| absensi.php | Lihat absensi & rekapitulasi |

### Database
| File | Deskripsi |
|------|-----------|
| db.sql | Database setup & data default |

### Assets (assets/)
| File | Deskripsi |
|------|-----------|
| css/style.css | Custom styling Bootstrap |
| js/script.js | Custom JavaScript functions |

## File Size Overview

```
Total ukuran aplikasi: ~200 KB
Database file (db.sql): ~5 KB
Assets (CSS + JS): ~15 KB
PHP files: ~180 KB
```

## File Edit Instructions

### WAJIB EDIT SEBELUM PRODUKSI:

1. **config/database.php**
   - Ubah DB_HOST jika perlu
   - Ubah DB_USER sesuai hosting
   - Ubah DB_PASS sesuai hosting
   - Ubah DB_NAME sesuai hosting

2. **config/constants.php**
   - Ubah BASE_URL ke domain Anda
   - Ubah SCHOOL_NAME jika perlu

3. **Database Password**
   - Ubah password admin user
   - Ubah password guru1 user
   - Ubah password siswa1 user

### JANGAN DIEDIT:
- .htaccess (kecuali ada masalah)
- includes/functions.php (kecuali ada bug)
- admin/*, guru/*, siswa/* (kecuali customize)

## File Dependencies

```
Semua halaman bergantung pada:
├── config/database.php
├── config/constants.php
└── includes/functions.php

Admin pages bergantung pada:
├── includes/header.php
└── includes/footer.php

Assets dipanggil dari:
├── assets/css/style.css (Bootstrap 4.6)
├── assets/js/script.js
├── CDN Bootstrap
├── CDN Font Awesome
└── CDN jQuery
```

## Version History

### v1.0.0 (Initial Release)
- ✅ Core sistem login
- ✅ Dashboard untuk 3 role
- ✅ CRUD Siswa, Guru, Mapel, Kelas
- ✅ Input dan laporan nilai
- ✅ Lihat absensi siswa
- ✅ Profil user management
- ✅ Responsive design

## File Upload Instructions

### Untuk Upload ke Hosting:

```bash
# JANGAN UPLOAD:
- HOSTING_CHECKLIST.md
- SETUP_DATABASE.md
- QUICK_START.md
- DOKUMENTASI_API.md
- REQUIREMENTS.md
- .git/ (jika ada)
- node_modules/ (jika ada)

# HARUS UPLOAD:
- Semua folder dan file kecuali di atas
- config/ folder
- includes/ folder
- admin/, guru/, siswa/ folder
- assets/ folder
- *.php file
- db.sql file
- .htaccess file
```

### Struktur Upload di Server:

```
public_html/
└── akademik/              ← Root aplikasi
    ├── config/
    ├── includes/
    ├── admin/
    ├── guru/
    ├── siswa/
    ├── assets/
    ├── login.php
    ├── index.php
    ├── profile.php
    ├── change-password.php
    ├── logout.php
    ├── db.sql
    └── .htaccess
```

## Testing Checklist

Sebelum go-live, test file berikut:
- [ ] login.php - Test dengan semua role
- [ ] config/database.php - Test koneksi
- [ ] admin/siswa.php - Test CRUD
- [ ] guru/nilai.php - Test input nilai
- [ ] siswa/nilai.php - Test lihat nilai
- [ ] profile.php - Test edit profile
- [ ] change-password.php - Test ubah password

## Support & Maintenance

- Update database secara berkala
- Monitor error logs
- Backup files & database
- Update PHP/MySQL jika perlu
- Review security regularly

---

**Dokumentasi ini untuk v1.0.0**
