# Dokumentasi Lengkap API dan Fungsi

## Daftar Fungsi Utama

### Database Functions (config/database.php)

#### query($sql)
Mengexekusi query SELECT dan mengembalikan array hasil
```php
$result = query("SELECT * FROM siswa");
```

#### get_row($sql)
Mengambil satu baris hasil query
```php
$siswa = get_row("SELECT * FROM siswa WHERE id = 1");
```

#### execute($sql)
Mengexekusi query INSERT, UPDATE, DELETE
```php
execute("INSERT INTO siswa VALUES (...)");
```

#### count_rows($sql)
Menghitung jumlah baris hasil query
```php
$total = count_rows("SELECT * FROM siswa");
```

### Helper Functions (includes/functions.php)

#### is_logged_in()
Cek apakah user sudah login
```php
if (is_logged_in()) {
    // User sudah login
}
```

#### check_role($role)
Cek apakah user memiliki role tertentu, redirect jika tidak
```php
check_role(ROLE_ADMIN);
```

#### hash_password($password)
Hash password dengan bcrypt
```php
$hashed = hash_password("password123");
```

#### verify_password($password, $hash)
Verify password dengan hash
```php
if (verify_password("password123", $hash)) {
    // Password benar
}
```

#### redirect($url)
Redirect ke URL tertentu
```php
redirect('admin/siswa.php');
```

#### flash($type, $message)
Set pesan flash untuk ditampilkan di halaman berikutnya
```php
flash('success', 'Data berhasil disimpan');
```

#### format_date($date)
Format tanggal ke format Indonesia
```php
echo format_date('2024-01-15'); // Output: 15 Januari 2024
```

#### get_grade($nilai)
Mendapatkan grade dari nilai
```php
$grade = get_grade(85); // Output: A
```

#### hitung_nilai_akhir($harian, $uts, $uas)
Hitung nilai akhir dari nilai harian, UTS, UAS
```php
$akhir = hitung_nilai_akhir(80, 75, 85);
// Formula: (Harian * 0.3) + (UTS * 0.3) + (UAS * 0.4)
```

## Struktur Data

### User (Session)
```php
$_SESSION['user_id']    // ID user
$_SESSION['username']   // Username
$_SESSION['role']       // Role: admin, guru, siswa
$_SESSION['email']      // Email
```

### Siswa Table
```
id (PK)
nim (UNIQUE)
nama
tanggal_lahir
jenis_kelamin (Laki-laki, Perempuan)
alamat
no_telepon
nama_ortu
kelas_id (FK)
user_id (FK)
created_at
```

### Guru Table
```
id (PK)
nip (UNIQUE)
nama
tanggal_lahir
jenis_kelamin
alamat
no_telepon
user_id (FK)
created_at
```

### Nilai Table
```
id (PK)
siswa_id (FK)
mapel_id (FK)
nilai_harian
nilai_uts
nilai_uas
nilai_akhir (auto calculated)
grade (auto calculated)
semester
tahun_ajaran
created_at
updated_at
```

### Absensi Table
```
id (PK)
siswa_id (FK)
mapel_id (FK)
tanggal
status (Hadir, Sakit, Izin, Alpa)
keterangan
created_at
```

## Contoh Implementasi

### Menambah Siswa Baru
```php
// Membuat user
$password = hash_password("default_password");
$sql_user = "INSERT INTO users (username, email, password, role) 
             VALUES ('siswa_baru', 'siswa@mail.com', '$password', 'siswa')";
execute($sql_user);
$user_id = $conn->insert_id;

// Membuat siswa
$sql_siswa = "INSERT INTO siswa (nim, nama, tanggal_lahir, ..., user_id) 
              VALUES ('2024001', 'Nama Siswa', '2006-01-15', ..., $user_id)";
execute($sql_siswa);
```

### Input Nilai dengan Auto Kalkulasi
```php
$nilai_harian = 80;
$nilai_uts = 75;
$nilai_uas = 85;
$nilai_akhir = hitung_nilai_akhir($nilai_harian, $nilai_uts, $nilai_uas);
$grade = get_grade($nilai_akhir);

$sql = "INSERT INTO nilai 
        (siswa_id, mapel_id, nilai_harian, nilai_uts, nilai_uas, nilai_akhir, grade, semester, tahun_ajaran)
        VALUES ($siswa_id, $mapel_id, $nilai_harian, $nilai_uts, $nilai_uas, $nilai_akhir, '$grade', 1, '2024/2025')";
execute($sql);
```

### Mendapatkan Laporan Nilai Siswa
```php
$laporan = query("
    SELECT n.*, m.nama_mapel, g.nama as guru_nama 
    FROM nilai n 
    JOIN mapel m ON n.mapel_id = m.id 
    LEFT JOIN guru g ON m.guru_id = g.id 
    WHERE n.siswa_id = $siswa_id AND n.semester = 1 AND n.tahun_ajaran = '2024/2025'
    ORDER BY m.nama_mapel
");
```

### Filter Absensi per Siswa
```php
$absensi = query("
    SELECT * FROM absensi 
    WHERE siswa_id = $siswa_id 
    ORDER BY tanggal DESC
");

// Count status
$hadir = count_rows("SELECT * FROM absensi WHERE siswa_id = $siswa_id AND status = 'Hadir'");
$sakit = count_rows("SELECT * FROM absensi WHERE siswa_id = $siswa_id AND status = 'Sakit'");
$izin = count_rows("SELECT * FROM absensi WHERE siswa_id = $siswa_id AND status = 'Izin'");
$alpa = count_rows("SELECT * FROM absensi WHERE siswa_id = $siswa_id AND status = 'Alpa'");
```

## Query Berguna

### Siswa per Kelas
```sql
SELECT s.* FROM siswa s 
WHERE s.kelas_id = $kelas_id 
ORDER BY s.nama
```

### Mapel per Guru
```sql
SELECT * FROM mapel 
WHERE guru_id = $guru_id
```

### Rata-rata Nilai Siswa
```sql
SELECT siswa_id, AVG(nilai_akhir) as rata_rata
FROM nilai
GROUP BY siswa_id
```

### Top 10 Siswa Berprestasi
```sql
SELECT s.id, s.nama, AVG(n.nilai_akhir) as rata_rata
FROM siswa s
JOIN nilai n ON s.id = n.siswa_id
GROUP BY s.id
ORDER BY rata_rata DESC
LIMIT 10
```

## Best Practices

### 1. Security
- Selalu escape input user: `escape_string($_POST['nama'])`
- Verify user role sebelum operasi: `check_role(ROLE_ADMIN)`
- Jangan simpan password plain text, gunakan hash

### 2. Error Handling
```php
if ($result) {
    flash('success', 'Data berhasil disimpan');
    redirect('page.php');
} else {
    flash('danger', 'Gagal menyimpan data');
}
```

### 3. Session Management
```php
// Check login di awal halaman protected
if (!is_logged_in()) {
    redirect('login.php');
}

// Selalu check role
check_role(ROLE_ADMIN);
```

### 4. Database Queries
- Selalu gunakan prepared statements untuk input user
- Escape string untuk keamanan
- Optimize query dengan index yang tepat

## Troubleshooting

### Function not found
- Pastikan `includes/functions.php` sudah di-include
- Pastikan `config/database.php` sudah di-include

### Database connection error
- Check `config/database.php` configuration
- Verify database dan user sudah ada
- Check MySQL service running

### Data tidak muncul
- Verify SQL query syntax
- Check data sudah ada di database
- Use `var_dump()` untuk debug

---

**Dokumentasi ini akan terus diupdate sesuai pengembangan**
