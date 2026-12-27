<?php

class DashboardController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void
    {
        $counts = [
            'Mahasiswa'   => ['index', (int) $this->pdo->query('SELECT COUNT(*) FROM mahasiswa')->fetchColumn()],
            'Dosen'       => ['dosen', (int) $this->pdo->query('SELECT COUNT(*) FROM dosen')->fetchColumn()],
            'Mata Kuliah' => ['mk', (int) $this->pdo->query('SELECT COUNT(*) FROM mata_kuliah')->fetchColumn()],
            'KRS'         => ['krs', (int) $this->pdo->query('SELECT COUNT(*) FROM krs')->fetchColumn()],
        ];
        require __DIR__ . '/../Views/dashboard/index.php';
    }
}