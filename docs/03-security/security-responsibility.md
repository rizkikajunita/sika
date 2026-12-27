# Security Responsibility Matrix

| Kontrol | Lokasi | Cara Verifikasi | Status |
|---|---|---|---|
| Action allow-list | Router (public/index.php) | ?action=acak menampilkan "Halaman tidak ditemukan." | PASS |
| HTTP method check | Controller delete | GET ke delete menampilkan "Method tidak diizinkan." | PASS |
| Server validation | Controller | email tidak valid ditolak | PASS |
| Prepared statement | Model | Code review: query berparameter memakai prepare() | PASS || Output encoding | View | <b>coba</b> tampil sebagai teks | PASS |
| Secret hygiene | Config/.gitignore | Repository hanya berisi file .example | PASS |
| Least privilege DB | Akun sika_app | SHOW GRANTS: SELECT, INSERT, UPDATE, DELETE | PASS |