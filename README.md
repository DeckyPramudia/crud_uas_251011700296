# Sistem Informasi Sarana dan Prasarana

Aplikasi CRUD Laravel untuk pengelolaan data sarana dan prasarana.

## Identitas Project

- Nama project: `crud_uas_251011700296`
- Database: `decky_uas_251011700296`
- Laravel: 13
- PHP: 8.3
- NIM: `251011700296`
- Kategori: Data Sarana Prasarana

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Laragon atau XAMPP
- MySQL
- Browser Chrome, Edge, atau Firefox

## Instalasi

1. Masuk ke folder project:

   ```powershell
   cd C:\laragon\www\crud_uas_251011700296
   ```

2. Instal dependency:

   ```powershell
   composer install
   ```

3. Buat database `decky_uas_251011700296` di MySQL.

4. Sesuaikan koneksi database pada `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=decky_uas_251011700296
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan aplikasi:

   ```powershell
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

6. Buka:

   - Publik: `http://127.0.0.1:8000`
   - Login: `http://127.0.0.1:8000/login`
   - Backend: `http://127.0.0.1:8000/admin/sarana`

## Akun Login Demo

| Username | Password |
|---|---|
| `admin` | `admin123` |
| `decky` | `decky123` |

## Kolom Data

Tabel `data_sarana_prasaranas` memiliki kolom:

- `id_sarana`
- `gambar`
- `nama_sarana`
- `jenis`
- `kondisi`
- `lokasi`

## Fitur

- Halaman publik dan detail sarana tanpa login
- Login menggunakan tabel `users`
- CRUD data sarana prasarana
- Upload gambar
- Validasi data
- DataTables
- Export laporan PDF
- Halaman backend terlindungi autentikasi
- Dashboard statistik dan grafik kondisi sarana
- Pencarian serta filter nama, lokasi, jenis, dan kondisi
- Riwayat aktivitas tambah, ubah, dan hapus
- Preview gambar sebelum upload

## Backup Database

Cadangan database tersedia di `database-backup/decky_uas_251011700296.sql`.
