# SIKA v1.0 - Sistem Informasi Akademik

Aplikasi akademik dengan PHP (MVC manual), PDO, dan MariaDB.

## Kebutuhan
XAMPP (PHP 8 dan MariaDB) serta browser.

## Instalasi
1. Salin folder `sika` ke `C:\xampp\htdocs`, lalu jalankan Apache dan MySQL.
2. Di phpMyAdmin, buat database `sika_db`.
3. Import berurutan: `database/sika.sql`, `sql/final.sql`, `sql/auth.sql`.
4. Buat akun database aplikasi (ganti password):

```sql
CREATE USER IF NOT EXISTS 'sika_app'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON sika_db.* TO 'sika_app'@'localhost';
```

5. Salin `config/config.example.php` menjadi `config/config.php`, lalu isi password di atas.
6. Buat akun login dari folder proyek (ganti password):

```
C:\xampp\php\php.exe tools\make-user.php admin PASSWORD_ADMIN admin
C:\xampp\php\php.exe tools\make-user.php dosen PASSWORD_DOSEN dosen
C:\xampp\php\php.exe tools\make-user.php mhs PASSWORD_MHS mahasiswa NIM_MAHASISWA
```

7. Buka http://localhost/sika/public/

## Hak akses
| Role | Akses |
|---|---|
| Admin | Melihat, menambah, mengubah, dan menghapus data |
| Dosen | Melihat data akademik saja |
| Mahasiswa | Dashboard, mata kuliah, profil dan KRS sendiri |

## Struktur folder
- `app/` : Core, Controllers, Models, Views, Entities
- `config/` : konfigurasi database
- `public/` : web root (router, CSS, JavaScript)
- `database/`, `sql/` : skema database
- `tools/` : pembuat akun
- `docs/` : dokumentasi dan hasil tes

## Tes singkat
Login tiap role. Sebagai dosen, buka `index.php?action=create`, harus muncul 403.
Hasil lengkap ada di `docs/04-testing/`.

## Keterbatasan
Belum ada MFA, reset password, audit log, pembatasan percobaan login terdistribusi, dan hardening HTTPS produksi.