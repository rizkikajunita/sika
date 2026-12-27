# Secure Coding Checklist - SIKA Bab 6

| Kontrol | Ya/Tidak | Evidence |
|---|---|---|
| PDO memakai akun aplikasi terbatas, bukan root | Ya | config/database.php memakai user sika_app |
| Query dinamis memakai prepare/execute | Ya | tambah.php, edit.php, dan hapus.php memakai prepare/execute || Server-side validation diterapkan | Ya | Email coba@abc ditolak |
| Output HTML memakai encoding sesuai konteks | Ya | index.php memakai e(); tag script tampil sebagai teks |
| Mutasi data memakai POST | (cek) | hapus.php menolak GET. Cek method form di tambah.php dan edit.php |
| Mutasi data memakai POST | Ya | Form tambah, edit, dan hapus memakai method post; hapus.php menolak GET || Error internal tidak ditampilkan ke user | Ya | MySQL dimatikan: hanya "Koneksi database gagal" |
| Test case valid/invalid/security terdokumentasi | Ya | crud-test-result.md |
| Defect telah diretest setelah perbaikan | Ya | defect-log.md (DEF-001) |
Catatan: aplikasi belum memiliki proteksi CSRF dan autentikasi/otorisasi. POST bukan penggantinya.