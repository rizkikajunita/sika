# Hasil Uji CRUD - SIKA Bab 6
Tanggal uji: 25 Desember 2026

| No | Skenario | Input/Aksi | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Tambah mahasiswa valid | Data baru lewat form | Tersimpan dan tampil | PASS |
| 2 | Email invalid | coba@abc | "Format email tidak valid." | PASS |
| 3 | NIM/email duplikat | NIM TI22250011 | "NIM atau email sudah digunakan." | PASS |
| 4 | Edit mahasiswa | Ubah nama data uji UJI123 | Perubahan tersimpan | PASS |
| 5 | NIM tidak ada | edit.php?nim=TIDAKADA | "Data mahasiswa tidak ditemukan." | PASS |
| 6 | Delete data uji | Tombol Hapus | Data terhapus, pesan sukses tampil | PASS |
| 7 | GET ke hapus.php | Buka URL langsung | "Method tidak diizinkan." | PASS |
| 8 | Teks mirip SQL | Rina' OR '1'='1 | Tersimpan sebagai teks biasa | PASS |
| 9 | Markup/script-like input | <script>a</script> | Tampil sebagai teks | PASS |
| 10 | Credential repository | Periksa .gitignore dan database.example.php | Tidak ada password nyata | PASS |
| 11 | Database unavailable | MySQL dimatikan | "Koneksi database gagal" tanpa detail | PASS |
| 12 | Retest defect | DEF-001 | (isi setelah retest) | (cek) |