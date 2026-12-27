# Final Security Review SIKA v1.0

## Kontrol yang diterapkan
| Kontrol | Penerapan | Bukti |
|---|---|---|
| Password | Disimpan sebagai hash, dicek dengan password_verify | tools/make-user.php, AuthController |
| Session | ID diganti setelah login dan logout, cookie HttpOnly dan SameSite=Lax | Code review Auth.php dan AuthController.php |
| Hak akses | Role diperiksa di router sebelum halaman dijalankan | T05-T07, REC-04 |
| Data mahasiswa sendiri | NIM diambil dari session | T08, REC-05 |
| CSRF | Semua request POST wajib membawa token | T18 |
| SQL injection | Input pengguna dikirim lewat prepared statement | T22 |
| XSS | Output di-escape dengan e() | T21 |
| Pembatasan login | 5 kali gagal, dikunci 60 detik | T19, T20 |
| Hak akses database | sika_app hanya SELECT, INSERT, UPDATE, DELETE | SHOW GRANTS dan GRANT |
| Rahasia | config.php tidak disimpan di repository | .gitignore |

## Security debt
| Kekurangan | Risiko | Rencana |
|---|---|---|
| Penguncian login hanya berbasis session | Bisa dilewati dengan menghapus cookie | Batasi di sisi server per akun atau IP |
| Password akun mahasiswa mudah ditebak jika memakai NIM | Akun diambil alih | Wajibkan password kuat dan ganti saat login pertama |
| Belum ada session timeout | Session lama disalahgunakan | Tambah batas waktu |
| Cookie belum Secure, belum HTTPS | Data bisa disadap | Aktifkan HTTPS |
| Belum ada MFA, reset password, audit log | Akun dan perubahan sulit diamankan dan ditelusuri | Pengembangan berikutnya |