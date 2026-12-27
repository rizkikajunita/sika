<?php

class ProfilController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void
    {
        // NIM diambil dari akun yang login, bukan dari alamat browser
        $nim = Auth::user()['nim'];

        $stmt = $this->pdo->prepare('SELECT m.nim, m.nama, m.email, m.angkatan, p.nama_prodi
            FROM mahasiswa m JOIN prodi p ON p.id_prodi = m.id_prodi
            WHERE m.nim = ?');
        $stmt->execute([$nim]);
        $profil = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$profil) {
            http_response_code(404);
            echo 'Data mahasiswa tidak ditemukan.';
            return;
        }

        $stmt = $this->pdo->prepare('SELECT mk.kode_mk, mk.nama_mk, mk.sks, k.tahun_akademik, k.semester_ambil
            FROM krs k JOIN mata_kuliah mk ON mk.kode_mk = k.kode_mk
            WHERE k.nim = ?
            ORDER BY k.tahun_akademik DESC, mk.kode_mk');
        $stmt->execute([$nim]);
        $krs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/profil/index.php';
    }
}