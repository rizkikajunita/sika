# Final Scope SIKA v1.0

## Fitur wajib dan acceptance criteria
| ID | Fitur | Dianggap berhasil jika |
|---|---|---|
| REQ-AUTH-01 | Login | Akun benar bisa masuk, password salah ditolak dengan pesan umum, password tersimpan sebagai hash |
| REQ-AUTH-02 | Logout | Lewat POST dengan token CSRF, session dihapus |
| REQ-AUTHZ-01 | Hak akses | Admin CRUD, Dosen hanya baca, Mahasiswa hanya profil dan KRS sendiri, akses terlarang 403 |
| REQ-MHS-01 | Tambah mahasiswa | Data valid tersimpan, email salah dan NIM/email ganda ditolak |
| REQ-MHS-02 | Ubah mahasiswa | Perubahan tersimpan, NIM tidak ada menghasilkan 404 |
| REQ-MHS-03 | Hapus mahasiswa | Hanya lewat POST dengan token CSRF |
| REQ-DSN-01 | CRUD dosen | Admin bisa tambah, lihat, ubah, hapus |
| REQ-MK-01 | CRUD mata kuliah | Admin bisa tambah, lihat, ubah, hapus |
| REQ-KRS-01 | KRS | NIM dan kode MK valid tersimpan, data ganda ditolak |
| REQ-DASH-01 | Dashboard | Jumlah data diambil dari database, hanya setelah login |
| REQ-SRC-01 | Pencarian | Minimal satu tabel bisa dicari |
| REQ-UI-01 | Responsif | Bisa dipakai di HP dan laptop |
| REQ-UI-02 | JavaScript | Minimal dua interaksi |
| REQ-SEC-01 | Keamanan data | Prepared statement, output di-escape, validasi server, POST + CSRF |

## Batasan
Data demo harus fiktif. Aplikasi dijalankan di localhost.

## Di luar scope (backlog)
MFA, reset password, audit log, rate limiting terdistribusi, session timeout, automated test, HTTPS produksi.