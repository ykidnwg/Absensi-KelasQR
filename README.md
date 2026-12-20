# Hadiriin — Absensi Kelas QR

Aplikasi absensi kelas berbasis web yang dibuat untuk tugas kelompok mata kuliah
Pemrograman Aplikasi Berbasis Web. Dosen membuat sesi absensi, lalu mahasiswa
mencatat kehadiran dengan memindai QR code dari sesi tersebut.

## Fitur

- Login untuk tiga role: admin, dosen, dan mahasiswa
- Register akun mahasiswa (role otomatis mahasiswa)
- CRUD data dosen, mahasiswa, dan kelas oleh admin
- Pembuatan sesi absensi dan QR code oleh dosen
- Scan QR oleh mahasiswa untuk mencatat kehadiran
- Riwayat absensi mahasiswa
- Rekap absensi untuk admin dan dosen

## Teknologi

- PHP 8.3
- Laravel 13
- Blade untuk tampilan
- SQLite untuk database lokal
- Vite untuk asset frontend

## Cara Menjalankan

Pastikan PHP, Composer, dan Node.js sudah terpasang, lalu jalankan:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Di Windows PowerShell, perintah menyalin file env:

```powershell
Copy-Item .env.example .env
```

Setelah itu buka `http://127.0.0.1:8000` di browser.

Seeder membuat data contoh berupa satu admin, satu dosen, dua kelas, dan
sepuluh mahasiswa. Akun contohnya bisa dilihat di
`database/seeders/DatabaseSeeder.php`.

## Struktur Singkat

- `app/Http/Controllers` — controller untuk auth, CRUD, sesi absensi, dan QR
- `app/Models` — model User, Mahasiswa, Kelas, SesiAbsensi, dan Absensi
- `database/migrations` — struktur tabel database
- `database/seeders` — data contoh untuk pengujian
- `resources/views` — tampilan Blade per role
- `routes/web.php` — daftar route aplikasi

## Anggota Kelompok

- Muhamad Wildan Mubarok — 20240040017
- Wulandari Meilani Putri — 20240040016
- Alifia Sandra — 20240040169
- M. Rizki Aulian — 20240040076
- Yuli Nur Anggraeni — 20240040033
- Dimas Budi Santoso — 20240040002


