# Traceability Matrix

| Req ID | Implementasi | Test ID | Evidence | Status |
|---|---|---|---|---|
| REQ-AUTH-01 | AuthController::login, password_verify | T01, T02, T19 | Screenshot login berhasil, gagal, terkunci | PASS |
| REQ-AUTH-02 | AuthController::logout, Auth::checkCsrf | T04, T18, T20 | Screenshot logout dan 403 token | PASS |
| REQ-AUTHZ-01 | public/index.php, Auth::requireRole, ProfilController | T05-T08 | Screenshot 403 dan profil sendiri | PASS |
| REQ-MHS-01 | MahasiswaController::create | T23, REG-03, REG-04 (Bab 7) | Screenshot tambah, email salah, data ganda | PASS |
| REQ-MHS-02 | MahasiswaController::edit | T14, REG-06 (Bab 7) | Screenshot ubah dan data tidak ditemukan | PASS |
| REQ-MHS-03 | MahasiswaController::delete | T23, T17 | Screenshot konfirmasi hapus | PASS |
| REQ-DSN-01 | DosenController, DosenModel | T10, T25 | Screenshot tabel dosen | PASS |
| REQ-MK-01 | MataKuliahController, MataKuliahModel | T11, T24 | Screenshot tabel mata kuliah | PASS |
| REQ-KRS-01 | KrsController, KrsModel | T12, T13, REC-06 | Screenshot daftar KRS | PASS |
| REQ-DASH-01 | DashboardController | T03, T09 | Screenshot Dashboard | PASS |
| REQ-SRC-01 | Pencarian di daftar mahasiswa | T15 | Screenshot hasil pencarian | PASS |
| REQ-UI-01 | style.css | T16 | Screenshot tampilan HP | PASS |
| REQ-UI-02 | Pencarian dan kotak konfirmasi JavaScript | T15, T17 | Screenshot | PASS |
| REQ-SEC-01 | Prepared statement, e(), CSRF | T18, T21, T22 | Screenshot | PASS |