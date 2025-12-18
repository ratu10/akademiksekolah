# Setup Database

## Langkah-Langkah Setup

### Menggunakan phpMyAdmin

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik menu "SQL" atau "Import"
3. Upload file `db.sql` ini
4. Atau copy-paste isi file ini ke SQL editor
5. Klik "Eksekusi" atau "Execute"

### Menggunakan Command Line (MySQL)

```bash
mysql -u root -p < db.sql
```

Atau jika ada password database:

```bash
mysql -u root -p nama_password < db.sql
```

### Hasil Database Setup

Database akan memiliki table-table:
- users
- siswa
- guru
- kelas
- mapel
- kelas_mapel
- nilai
- absensi
- tahun_ajaran

### Data Testing

Setelah import, ada data default:
- Admin: username: admin / password: password
- Guru: username: guru1 / password: password
- Siswa: username: siswa1 / password: password

**PENTING**: Ubah password ini setelah setup selesai!

---

Silakan jalankan query dari file `db.sql` terlebih dahulu sebelum mengakses aplikasi.
