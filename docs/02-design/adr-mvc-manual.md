# Architecture Decision Note: MVC Manual

## Konteks
CRUD Bab 6 mencampur koneksi, query, validasi, dan HTML dalam file yang sama.

## Keputusan
Memakai MVC manual tanpa framework:
- public/index.php: router dengan allow-list action
- Controller: mengatur request, validasi, redirect
- Model: query dengan PDO
- View: tampilan dan output encoding
- Database: membuat koneksi PDO

## Alasan
Tanggung jawab lebih jelas, kode lebih mudah dirawat, dan alur MVC dapat dipelajari langsung.

## Konsekuensi
Jumlah file bertambah, dan routing serta pemuatan class diatur manual.

## Batas ruang lingkup
Belum ada login, authorization, dan perlindungan CSRF. Ketiganya dicatat sebagai pengembangan berikutnya.