# SIKA - Sistem Informasi Akademik (Bab 6)
CRUD Data Mahasiswa dengan PHP, PDO, dan MariaDB.

## Instalasi
1. Salin folder `sika` ke `htdocs` XAMPP, lalu jalankan Apache dan MySQL.
2. Buat database `sika_db`, lalu import `database/sika.sql` lewat phpMyAdmin.
3. Buat akun database `sika_app` dengan hak SELECT, INSERT, UPDATE, DELETE pada `sika_db`.
4. Salin `config/database.example.php` menjadi `config/database.php`, lalu isi password lokal.
5. Buka http://localhost/sika/mahasiswa/index.php

## Struktur
- `assets/css/style.css` - tampilan
- `config/` - konfigurasi database
- `database/sika.sql` - skema dan data
- `mahasiswa/` - index, tambah, edit, hapus
- `docs/` - checklist keamanan, hasil uji, defect log
