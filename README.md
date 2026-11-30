# Portal Berita Kampus

Aplikasi web portal berita berbasis Laravel, dibuat sebagai **Tugas Pengganti UTS** mata kuliah pemrograman web.

## Deskripsi Aplikasi

Portal Berita Kampus adalah aplikasi untuk mengelola dan menampilkan berita kampus.
Pengunjung dapat membaca berita dan memberi komentar tanpa perlu login, sedangkan
pengelola (admin) mengelola kategori, penulis, artikel, dan komentar melalui halaman
admin yang dilindungi login.

Permasalahan yang diselesaikan: pengelolaan berita yang sebelumnya tidak terpusat
menjadi satu sistem yang terstruktur (artikel, kategori, penulis, dan komentar tersimpan
di database) dengan pemisahan jelas antara halaman publik dan halaman admin.

## Fitur Utama

**Halaman publik (tanpa login)**
- Daftar berita yang berstatus *terbit*, dengan pagination (9 berita per halaman)
- Pencarian berdasarkan judul dan filter berdasarkan kategori
- Halaman detail berita beserta berita terkait (kategori yang sama)
- Form komentar pengunjung dengan validasi dan pembatasan 5 komentar per menit per IP

**Halaman admin (wajib login)**
- Login dan logout (pendaftaran akun dinonaktifkan)
- Dashboard: jumlah artikel, penulis, kategori, komentar, serta artikel dan komentar terbaru
- CRUD **Kategori**, **Penulis**, dan **Artikel** (status draft/terbit, tanggal terbit)
- Kelola **Komentar** (melihat dan menghapus komentar)
- Kategori atau penulis yang masih dipakai artikel tidak dapat dihapus

## Struktur Database

| Tabel | Kolom utama |
|---|---|
| `users` | name, email, password (akun admin) |
| `kategoris` | nama_kategori (unik), deskripsi |
| `penulis` | nama, email (unik), bio |
| `artikels` | kategori_id, penulis_id, judul, isi, status, tanggal_terbit |
| `komentars` | artikel_id, nama_pengomentar, isi_komentar |

Relasi antartabel:
- Satu **kategori** memiliki banyak **artikel**
- Satu **penulis** memiliki banyak **artikel**
- Satu **artikel** memiliki banyak **komentar**

## Teknologi yang Digunakan

- Laravel 13 dan PHP 8.3
- MySQL
- Blade Template
- Bootstrap 5 dan Laravel UI (autentikasi)
- Vite dan Node.js (build aset)

## Cara Menjalankan Aplikasi

Prasyarat: PHP 8.3 atau lebih baru, Composer, Node.js dan npm, serta MySQL.

1. Clone repository dan masuk ke foldernya:
   ```bash
   git clone https://github.com/USERNAME/portal-berita-kampus.git
   cd portal-berita-kampus
   ```
2. Install dependensi:
   ```bash
   composer install
   npm install
   ```
3. Salin file konfigurasi, lalu buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   (Di Windows CMD gunakan `copy .env.example .env`.)
4. Buat database kosong bernama `portal_berita` di MySQL, lalu sesuaikan pengaturan
   database di file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portal_berita
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Build aset dan jalankan server:
   ```bash
   npm run build
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`.

**Akun admin demo** (dibuat oleh seeder, hanya untuk pengujian):

- Email: `adminkampus@gmail.com`
- Password: `password123`

Halaman admin dapat dibuka lewat tombol **Login Admin** di pojok kanan atas, atau
langsung di `/login`.

## Keamanan Dasar

- Proteksi CSRF (`@csrf`) pada seluruh form
- Route admin dilindungi middleware `auth`
- Validasi input pada seluruh form (wajib diisi, format email, panjang teks, data unik)
- Output di Blade di-escape secara otomatis
- Pembatasan laju (throttle) pada pengiriman komentar
- File `.env` tidak disertakan di repository

## Anggota Kelompok

| Nama | NIM |
|---|---|
| (Siti Atsiilah Maisaan Nurhaeni) | (10124057) |
| (Olivia Nathania Sipayung) | (10124087) |