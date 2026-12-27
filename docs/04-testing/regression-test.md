# Regression Test Bab 7

| ID | Skenario | Expected Result | Actual | Status |
|---|---|---|---|---|
| REG-01 | READ daftar mahasiswa | Data tampil + prodi | Data dan prodi tampil | PASS |
| REG-02 | CREATE valid | Tersimpan sekali | UJI456 tersimpan sekali | PASS |
| REG-03 | CREATE email invalid | Ditolak server | Muncul "Format email tidak valid." | PASS |
| REG-04 | CREATE NIM/email duplikat | Pesan terkontrol | Ditolak dengan pesan terkontrol | PASS |
| REG-05 | EDIT NIM valid | Form terisi | Form terisi data UJI123 | PASS |
| REG-06 | EDIT NIM tidak ditemukan | Response terkontrol | "Data mahasiswa tidak ditemukan." | PASS |
| REG-07 | UPDATE valid | Perubahan tersimpan | Nama berubah | PASS |
| REG-08 | DELETE via POST | Data terhapus | UJI123 terhapus | PASS |
| REG-09 | DELETE via GET | Ditolak | "Method tidak diizinkan." | PASS |
| REG-10 | Input markup HTML | Tampil sebagai teks | `<b>coba</b>` tampil sebagai teks | PASS |
| REG-11 | Action acak | Ditolak | "Halaman tidak ditemukan." | PASS |
| REG-12 | Review credential | Tidak ada secret nyata | Folder config hanya berisi file .example tanpa password asli | PASS |