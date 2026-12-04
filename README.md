# Laravel Bank Sampah - Muhammad Akbari Hidayah (07TPLP023)

Aplikasi web Sistem Informasi Bank Sampah berbasis Laravel untuk mengelola data nasabah, katalog harga sampah per kilogram, pencatatan transaksi setoran sampah yang otomatis menambah saldo nasabah, pengajuan serta verifikasi penarikan saldo, dan rekapitulasi laporan dalam format PDF.

## Identitas Mahasiswa
- **Nama:** Muhammad Akbari Hidayah
- **NIM:** 231011402065
- **Kelas:** 07TPLP023
- **Program Studi:** S1 Teknik Informatika, Universitas Pamulang
- **Mata Kuliah:** Pemrograman Web 2 (22TIF0433)
- **Dosen Pengampu:** Jaka Sutresna, S.Kom., M.Kom.

## Teknologi yang Digunakan
- PHP 8.x & Laravel 13
- MySQL / MariaDB
- Blade Template, Tailwind CSS, & Alpine.js
- Laravel Breeze (Autentikasi)
- `barryvdh/laravel-dompdf` (Cetak Laporan PDF)

## Langkah Instalasi
1. Clone repositori ini:
   ```bash
   git clone [https://github.com/endeavorbari-ops/laravel-bank-sampah-muhammad-akbari-hidayah-07tplp023.git](https://github.com/endeavorbari-ops/laravel-bank-sampah-muhammad-akbari-hidayah-07tplp023.git)
   cd laravel-bank-sampah-muhammad-akbari-hidayah-07tplp023
   ```
2. Install dependensi PHP via Composer:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env` dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database baru di MySQL/MariaDB dengan nama `db_bank_sampah`, lalu sesuaikan pengaturan koneksi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_bank_sampah
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan migrasi tabel sekaligus seeder data awal:
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di alamat `http://127.0.0.1:8000`.

## Akun Login Contoh (Setiap Role)
Seluruh akun demo menggunakan password yang sama: **`password`**

| Role | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@banksampah.test` | `password` | Kelola jenis sampah, kelola pengguna, transaksi setoran, verifikasi penarikan, laporan PDF |
| **Petugas** | `petugas@banksampah.test` | `password` | Input transaksi setoran sampah, verifikasi pencairan saldo, laporan PDF |
| **Nasabah** | `nasabah@banksampah.test` | `password` | Cek saldo aktif, katalog harga sampah, riwayat setoran, ajukan penarikan saldo |
