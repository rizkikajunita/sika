# Class Responsibility Matrix - SIKA Bab 7

| Class | Tanggung jawab | Data | Operasi publik | Tidak boleh |
|---|---|---|---|---|
| CivitasAkademika | Menyimpan identitas umum | nama, email | getNama(), getEmail() | Query database, merender HTML |
| Mahasiswa | Mewakili satu mahasiswa | nim, angkatan | labelIdentitas() | Membaca $_POST, query database |
| Dosen | Mewakili satu dosen | nidn | labelIdentitas() | Membaca $_POST, query database |

## Alasan visibility
- protected (nama, email): boleh dipakai class turunan.
- private (nim, angkatan, nidn): hanya milik class masing-masing.
- public (method): dipakai dari luar class.