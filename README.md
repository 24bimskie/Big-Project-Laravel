# Sistem Informasi Desa Wisata Edukasi Tanaman Herbal

Aplikasi web berbasis **Laravel 13**, **PHP 8.3+**, **MySQL**, **Blade Template**, **HTML**, **CSS**, dan **JavaScript** untuk pengelolaan informasi desa wisata edukasi tanaman herbal serta portal informasi pengunjung (read-only).

## Fitur Utama
1. **Portal Pengunjung (Read-Only)**:
   - Beranda interaktif dengan statistik dinamis dari database.
   - Profil desa wisata, sejarah, alamat, jarak tempuh, dan galeri kegiatan.
   - Katalog tanaman obat dengan fitur pencarian, filter kategori, dan modal detail.
   - Katalog resep herbal terhubung dengan tanaman obat beserta modal panduan pembuatan & keamanan.
   - Laporan transparansi dana desa dilengkapi grafik *Chart.js* dan filter bulan/tahun.
2. **Panel Admin (Dashboard & CRUD Lengkap)**:
   - Dashboard statistik real-time (jumlah profil, tanaman, resep, total pemasukan, total pengeluaran, saldo akhir otomatis, grafik bulanan, dan daftar transaksi terbaru).
   - **CRUD Profil Desa** (termasuk upload & ganti foto).
   - **CRUD Tanaman Herbal** (termasuk upload foto dan detail resep terkait).
   - **CRUD Resep Herbal** (termasuk relasi ke tanaman herbal dan upload foto).
   - **CRUD Pengelolaan Dana Desa** (perhitungan otomatis total pemasukan, pengeluaran, dan saldo akhir).

## Panduan Instalasi & Menjalankan Aplikasi
1. Ekstrak file `sistem-informasi-desa-wisata-herbal.zip` ke dalam folder kerja Anda (misalnya `C:\xampp\htdocs\sistem-informasi-desa-wisata-herbal`).
2. Buka folder project di **VS Code** dan jalankan terminal (`Ctrl + ~`).
3. Jalankan **XAMPP Control Panel**, lalu aktifkan **Apache** dan **MySQL**.
4. Buka `http://localhost/phpmyadmin` dan buat database baru dengan nama:
   ```sql
   CREATE DATABASE desa_wisata_herbal;
   ```
5. Pastikan file `.env` sudah ada (atau salin dari `.env.example`) dan sesuaikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=desa_wisata_herbal
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Install dependensi PHP menggunakan Composer:
   ```bash
   composer install
   ```
7. Generate key aplikasi Laravel:
   ```bash
   php artisan key:generate
   ```
8. Jika ingin membuat akun admin dan data contoh, isi `ADMIN_SEED_NAME`, `ADMIN_SEED_EMAIL`, dan `ADMIN_SEED_PASSWORD` di `.env` dengan kredensial lokal yang kuat. Jangan commit atau membagikan file `.env`. Kemudian jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
9. Buat symbolic link storage agar foto hasil upload tampil:
   ```bash
   php artisan storage:link
   ```
10. Jalankan server pengembangan lokal:
    ```bash
    php artisan serve
    ```
11. Buka browser dan akses `http://127.0.0.1:8000` (Halaman Pengunjung) atau `http://127.0.0.1:8000/admin/dashboard` (Panel Admin).
