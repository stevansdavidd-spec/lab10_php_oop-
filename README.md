# Lab10Web — PHP OOP dan Framework Modular

Aplikasi CRUD Manajemen Artikel untuk Praktikum 10 Pemrograman Web.

## Kebutuhan
- XAMPP/Laragon dengan Apache, PHP 8+ dan MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Ekstrak folder `Lab10Web` ke `htdocs` (XAMPP) atau document root server.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, impor file `database.sql`.
4. Periksa `config.php`. Pengaturan bawaan XAMPP: host `localhost`, user `root`, password kosong, database `lab10web`.
5. Pastikan Apache mengaktifkan `mod_rewrite` dan mengizinkan `.htaccess` (`AllowOverride All`).
6. Buka `http://localhost/Lab10Web/`.

Jika URL rewrite belum aktif, aktifkan `mod_rewrite` pada `httpd.conf`, restart Apache, dan sesuaikan `RewriteBase /Lab10Web/` pada `.htaccess`.

## Fitur
- Menampilkan daftar artikel
- Menambah artikel dengan validasi field wajib
- Mengubah artikel
- Menghapus artikel melalui metode POST
- Kategori dan status artikel
- Escaping output HTML dan prepared statement

## Struktur
- `class/`: class library Form dan Database
- `module/artikel/`: halaman CRUD artikel
- `template/`: header, sidebar, footer
- `assets/`: CSS
- `config.php`: konfigurasi database
- `index.php`: front controller dan router whitelist
- `.htaccess`: URL rewrite
- `database.sql`: skema database

## Daftar route
- `artikel/index`
- `artikel/tambah`
- `artikel/ubah?id=ID`
- `artikel/hapus` (POST)

## Pengujian
1. Buka daftar artikel.
2. Tambahkan artikel dengan semua field terisi.
3. Pastikan artikel muncul pada daftar.
4. Ubah judul atau status artikel.
5. Hapus artikel dan pastikan data hilang.
6. Akses route tidak terdaftar, misalnya `/Lab10Web/admin/rahasia`; aplikasi menampilkan 404.
7. Coba input tanda kutip dan karakter HTML untuk memastikan query aman dan output di-escape.

## Catatan
Project ini merupakan implementasi mandiri berbasis entitas artikel karena file CRUD praktikum sebelumnya tidak disertakan. Jika dosen mewajibkan integrasi tabel dari praktikum terdahulu, sesuaikan nama tabel/kolom dan field form.
