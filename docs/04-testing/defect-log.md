# Defect Log - SIKA Bab 6

| Defect ID | Gejala | Severity | Root Cause | Perbaikan | Retest |
|---|---|---|---|---|---|
| DEF-001 | Ada output baris kosong sebelum kode PHP di config/database.php (ditemukan saat review kode); berisiko "headers already sent" saat redirect | Low | Baris kosong sebelum <?php | Hapus baris kosong tersebut | PASS|