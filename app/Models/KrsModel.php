<?php

class KrsModel
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        $sql = 'SELECT k.id_krs, k.nim, m.nama, k.kode_mk, mk.nama_mk, k.tahun_akademik, k.semester_ambil
                FROM krs k
                JOIN mahasiswa m ON m.nim = k.nim
                JOIN mata_kuliah mk ON mk.kode_mk = k.kode_mk
                ORDER BY k.tahun_akademik DESC, k.nim, k.kode_mk';
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mahasiswa(): array
    {
        return $this->pdo->query('SELECT nim, nama FROM mahasiswa ORDER BY nim')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mataKuliah(): array
    {
        return $this->pdo->query('SELECT kode_mk, nama_mk FROM mata_kuliah ORDER BY kode_mk')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO krs (nim, kode_mk, tahun_akademik, semester_ambil) VALUES (:nim, :kode_mk, :tahun_akademik, :semester_ambil)');
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM krs WHERE id_krs = :id');
        $stmt->execute(['id' => $id]);
    }
}