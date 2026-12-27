# Final Test Result SIKA v1.0

Tanggal tes: 27 Desember 2026

| ID | Kategori | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|---|
| T01 | Login | Login admin dengan password benar | Masuk ke Dashboard | PASS |
| T02 | Login | Password salah | "Username atau password salah." | PASS |
| T03 | Login | Buka halaman tanpa login | Diarahkan ke Login | PASS |
| T04 | Login | Logout | Kembali ke Login | PASS |
| T05 | Hak akses | Dosen melihat data | Tanpa tombol Tambah, Edit, Hapus | PASS |
| T06 | Hak akses | Dosen membuka action=create | 403 Akses ditolak | PASS |
| T07 | Hak akses | Mahasiswa membuka daftar mahasiswa | 403 Akses ditolak | PASS |
| T08 | Hak akses | Mahasiswa membuka profil | Hanya profil dan KRS sendiri | PASS |
| T09 | Fungsi | Dashboard | Jumlah data tampil | PASS |
| T10 | Fungsi | Tambah dosen | Data tersimpan | PASS |
| T11 | Fungsi | Tambah mata kuliah | Data tersimpan | PASS |
| T12 | Fungsi | Simpan KRS | Data tersimpan | PASS |
| T13 | Fungsi | Simpan KRS ganda | Ditolak | PASS |
| T14 | Fungsi | Ubah data mahasiswa | Perubahan tersimpan | PASS |
| T15 | Fungsi | Pencarian "nina" | Hanya data Nina tampil | PASS || T16 | Tampilan | Ukuran HP | Tabel bisa digeser | PASS |
| T17 | Tampilan | Klik Hapus | Muncul kotak konfirmasi | PASS |
| T18 | Keamanan | Kirim POST tanpa token CSRF | 403 Token tidak valid | PASS |
| T19 | Login | Password salah 5 kali | Login dikunci 60 detik | PASS |
| T20 | Login | Login benar setelah 60 detik, lalu Logout | Bisa masuk dan keluar | PASS |
| T21 | Keamanan | Input tag HTML pada nama | Tampil sebagai teks | PASS |
| T22 | Keamanan | Input mirip SQL pada nama | Tersimpan sebagai teks, tanpa error | PASS |
| T23 | Fungsi | Tambah dan hapus mahasiswa | Data tersimpan lalu terhapus | PASS |
| T24 | Fungsi | Ubah dan hapus mata kuliah | Perubahan tersimpan lalu terhapus | PASS |
| T25 | Fungsi | Ubah dosen | Perubahan tersimpan | PASS |