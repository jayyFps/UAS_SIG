# SIG Desa Ujungwatu - Integrasi MySQL

Sistem Informasi Geografis (SIG) untuk Desa Ujungwatu dengan integrasi database MySQL.

## Struktur File

```
final/
├── backup.html              # File backup (versi tanpa database)
├── index.html               # File utama (akan dibuat)
├── api.js                   # Fungsi-fungsi API JavaScript
├── database.sql             # Script SQL untuk membuat database
├── migrate_data.php         # Script untuk migrasi data contoh
├── config/
│   └── database.php         # Konfigurasi koneksi database
└── api/
    ├── fasilitas.php        # API endpoint untuk CRUD fasilitas
    ├── infrastruktur.php    # API endpoint untuk CRUD infrastruktur
    └── lahan.php            # API endpoint untuk CRUD lahan
```

## Instalasi

### 1. Setup Database MySQL

1. Buka phpMyAdmin atau MySQL command line
2. Import file `database.sql` untuk membuat database dan tabel
   ```sql
   SOURCE database.sql;
   ```
   Atau copy-paste isi file `database.sql` ke phpMyAdmin SQL tab

### 2. Konfigurasi Database

Edit file `config/database.php` dan sesuaikan dengan konfigurasi MySQL Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Ganti jika perlu
define('DB_PASS', '');            // Ganti jika perlu
define('DB_NAME', 'sig_desa_ujungwatu');
```

### 3. Migrasi Data Contoh (Opsional)

Jalankan `migrate_data.php` di browser untuk menambahkan data contoh:
```
http://localhost/final/migrate_data.php
```

### 4. Akses Aplikasi

Buka file `index.html` di browser:
```
http://localhost/final/index.html
```

## Fitur

- ✅ CRUD Fasilitas (Titik/Point)
- ✅ CRUD Infrastruktur (Garis/Line)
- ✅ CRUD Lahan (Polygon)
- ✅ Pencarian fasilitas
- ✅ Statistik dashboard
- ✅ Peta interaktif dengan Leaflet
- ✅ Integrasi dengan MySQL database

## API Endpoints

### Fasilitas
- `GET api/fasilitas.php` - Ambil semua fasilitas
- `POST api/fasilitas.php` - Tambah fasilitas baru
- `PUT api/fasilitas.php` - Update fasilitas
- `DELETE api/fasilitas.php` - Hapus fasilitas

### Infrastruktur
- `GET api/infrastruktur.php` - Ambil semua infrastruktur
- `POST api/infrastruktur.php` - Tambah infrastruktur baru
- `PUT api/infrastruktur.php` - Update infrastruktur
- `DELETE api/infrastruktur.php` - Hapus infrastruktur

### Lahan
- `GET api/lahan.php` - Ambil semua lahan
- `POST api/lahan.php` - Tambah lahan baru
- `PUT api/lahan.php` - Update lahan
- `DELETE api/lahan.php` - Hapus lahan

## Catatan

- Pastikan XAMPP (Apache dan MySQL) sudah berjalan
- Pastikan database sudah dibuat sebelum menggunakan aplikasi
- File `backup.html` adalah versi tanpa database (hanya untuk referensi)

## Troubleshooting

### Error koneksi database
- Pastikan MySQL service berjalan
- Periksa konfigurasi di `config/database.php`
- Pastikan database `sig_desa_ujungwatu` sudah dibuat

### Error API tidak ditemukan
- Pastikan file API ada di folder `api/`
- Pastikan path relatif benar (file HTML harus di root folder)
- Periksa error di browser console (F12)

"# UAS_SIG" 
