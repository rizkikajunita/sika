<?php

class MataKuliahModel
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        return $this->pdo->query('SELECT kode_mk, nama_mk, sks, semester FROM mata_kuliah ORDER BY semester, kode_mk')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(string $kode): ?array
    {
        $stmt = $this->pdo->prepare('SELECT kode_mk, nama_mk, sks, semester FROM mata_kuliah WHERE kode_mk = :kode_mk');
        $stmt->execute(['kode_mk' => $kode]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester) VALUES (:kode_mk, :nama_mk, :sks, :semester)');
        $stmt->execute($data);
    }

    public function update(array $data): void
    {
        $stmt = $this->pdo->prepare('UPDATE mata_kuliah SET nama_mk = :nama_mk, sks = :sks, semester = :semester WHERE kode_mk = :kode_mk');
        $stmt->execute($data);
    }

    public function delete(string $kode): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM mata_kuliah WHERE kode_mk = :kode_mk');
        $stmt->execute(['kode_mk' => $kode]);
    }
}