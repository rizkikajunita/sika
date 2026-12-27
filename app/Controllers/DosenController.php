<?php

class DosenController
{
    public function __construct(private DosenModel $model) {}

    public function index(): void
    {
        $rows = $this->model->all();
        require __DIR__ . '/../Views/dosen/index.php';
    }

    public function create(): void
    {
        $this->form(false, ['nidn' => '', 'nama' => '', 'email' => '']);
    }

    public function edit(): void
    {
        $data = $this->model->find($_GET['nidn'] ?? '');
        if (!$data) {
            http_response_code(404);
            echo 'Data dosen tidak ditemukan.';
            return;
        }
        $this->form(true, $data);
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method tidak diizinkan.';
            return;
        }
        $this->model->delete($_POST['nidn'] ?? '');
        header('Location: index.php?action=dosen');
        exit;
    }

    private function form(bool $isEdit, array $data): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$isEdit) {
                $data['nidn'] = trim($_POST['nidn'] ?? '');
            }
            $data['nama'] = trim($_POST['nama'] ?? '');
            $data['email'] = trim($_POST['email'] ?? '');

            if (!preg_match('/^[0-9]{5,20}$/', $data['nidn'])) {
                $errors[] = 'NIDN harus 5-20 angka.';
            }
            if (strlen($data['nama']) < 3 || strlen($data['nama']) > 100) {
                $errors[] = 'Nama harus 3-100 karakter.';
            }
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 120) {
                $errors[] = 'Format email tidak valid.';
            }

            if (!$errors) {
                try {
                    $isEdit ? $this->model->update($data) : $this->model->create($data);
                    header('Location: index.php?action=dosen');
                    exit;
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                    $errors[] = 'NIDN atau email sudah dipakai.';
                }
            }
        }

        require __DIR__ . '/../Views/dosen/form.php';
    }
}