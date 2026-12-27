# Defect Log - SIKA Bab 6

| Defect ID | Gejala | Severity | Root Cause | Perbaikan | Retest |
|---|---|---|---|---|---|
| DEF-001 | Ada output baris kosong sebelum kode PHP di config/database.php (ditemukan saat review kode); berisiko "headers already sent" saat redirect | Low | Baris kosong sebelum <?php | Hapus baris kosong tersebut | PASS|


## Defect Bab 8

| ID | Temuan | Severity | Penyebab | Perbaikan | Retest |
|---|---|---|---|---|---|
| DEF-B8-01 | GRANT untuk sika_app gagal (#1133), tabel mysql.global_priv rusak (#1034) | High | Index tabel hak akses MariaDB rusak, penyebab awal belum diketahui | Backup sika_db, REPAIR TABLE global_priv dan db, FLUSH PRIVILEGES | PASS, GRANT berhasil |

## Recovery Test (database sika_uji)

| ID | Langkah | Hasil | Status |
|---|---|---|---|
| REC-01 | Import sika.sql, final.sql, auth.sql | 6 tabel terbentuk | PASS |
| REC-02 | Buat akun 3 role dengan make-user.php | Berhasil dibuat | PASS |
| REC-03 | Login tiga role | Berhasil | PASS |
| REC-04 | Dosen membuka action=create | 403 Akses ditolak | PASS |
| REC-05 | Mahasiswa membuka profil | Hanya data sendiri | PASS |
| REC-06 | Admin menyimpan KRS | Data tersimpan | PASS |
| REC-07 | Kembalikan config ke sika_db | Data asli tampil | PASS |
| DEF-B8-02 | Parse error di AuthController.php setelah diubah | High | Satu tanda } hilang saat mengganti baris | Seluruh isi file diganti | PASS setelah halaman dan login diuji ulang |