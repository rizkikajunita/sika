# MVC Request Trace: Edit Mahasiswa

URL: index.php?action=edit&nim=TI22250011

| No | Lapisan | Proses | Kontrol keamanan |
|---|---|---|---|
| 1 | Browser | Pengguna klik Edit, mengirim request GET | - |
| 2 | Router | public/index.php memuat konfigurasi dan class | Config di luar public/ |
| 3 | Core | Database membuat koneksi PDO | Akun least privilege |
| 4 | Router | Model dan Controller dibuat, action diperiksa | Allow-list action |
| 5 | Controller | edit() membaca nim dari URL | Pemeriksaan input |
| 6 | Model | find() mencari mahasiswa | Prepared statement |
| 7 | Controller | Jika data tidak ada, tampil "Data mahasiswa tidak ditemukan." | Respons terkontrol |
| 8 | Model | allProdi() mengambil daftar prodi | Query tanpa input pengguna |
| 9 | View | edit.php menampilkan form | Output encoding e() |
| 10 | Browser | Form edit tampil, NIM readonly | - |

Saat disimpan (POST), Controller hanya mengambil nama, email, angkatan, dan id_prodi dari form. NIM tetap memakai data dari database. Data divalidasi, Model menjalankan update() dengan prepared statement, lalu pengguna diarahkan ke daftar dengan status=ubah. Error database ditangkap dan ditampilkan sebagai pesan terkontrol.