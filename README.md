# Proyek Belajar Laravel - Tugas Pertemuan 13 s/d 18

Ini adalah proyek aplikasi web berbasis Laravel yang dibuat untuk menyelesaikan tugas perkuliahan dari Pertemuan 13 hingga 18.

## Identitas Pembuat
- **Nama:** Heni Setiawati
- **NIM:** (231011400801)

## Fitur yang Sudah Dibuat
1. Katalog Mata Kuliah (MVC)
2. Sistem Autentikasi & Hak Akses (Login/Register Multi-Role)
3. Web Client API Katalog Buku (Fetch API)
4. Error Handling (Halaman 404 Kustom)
5. Modul Laporan Kas & Transaksi (Export PDF, Excel/CSV, Print)

## Cara Menjalankan Proyek
1. Clone repositori ini.
2. Jalankan `composer install`.
3. Copy file `.env.example` menjadi `.env`.
4. Jalankan `php artisan key:generate`.
5. Atur koneksi database di `.env`, lalu jalankan `php artisan migrate`.
6. Jalankan server dengan `php artisan serve`.