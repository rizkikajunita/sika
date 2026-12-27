<?php

class DosenModel
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        return $this->pdo->query('SELECT nidn, nama, email FROM dosen ORDER BY nama')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(string $nidn): ?array
    {
        $stmt = $this->pdo->prepare('SELECT nidn, nama, email FROM dosen WHERE nidn = :nidn');
        $stmt->execute(['nidn' => $nidn]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO dosen (nidn, nama, email) VALUES (:nidn, :nama, :email)');
        $stmt->execute($data);
    }

    public function update(array $data): void
    {
        $stmt = $this->pdo->prepare('UPDATE dosen SET nama = :nama, email = :email WHERE nidn = :nidn');
        $stmt->execute($data);
    }

    public function delete(string $nidn): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM dosen WHERE nidn = :nidn');
        $stmt->execute(['nidn' => $nidn]);
    }
}