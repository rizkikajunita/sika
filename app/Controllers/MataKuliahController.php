<?php

class MataKuliahController
{
    public function __construct(private MataKuliahModel $model) {}

    public function index(): void
    {
        $rows = $this->model->all();
        require __DIR__ . '/../Views/mk/index.php';
    }

    public function create(): void
    {
        $this->form(false, ['kode_mk' => '', 'nama_mk' => '', 'sks' => '', 'semester' => '']);
    }

    public function edit(): void
    {
        $data = $this->model->find($_GET['kode_mk'] ?? '');
        if (!$data) {
            http_response_code(404);
            echo 'Data mata kuliah tidak ditemukan.';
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
        try {
            $this->model->delete($_POST['kode_mk'] ?? '');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') {
                throw $ex;
            }
            http_response_code(409);
            echo 'Mata kuliah masih dipakai di KRS, tidak bisa dihapus.';
            return;
        }
        header('Location: index.php?action=mk');
        exit;
    }

    private function form(bool $isEdit, array $data): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$isEdit) {
                $data['kode_mk'] = trim($_POST['kode_mk'] ?? '');
            }
            $data['nama_mk'] = trim($_POST['nama_mk'] ?? '');
            $data['sks'] = trim($_POST['sks'] ?? '');
            $data['semester'] = trim($_POST['semester'] ?? '');

            if (!preg_match('/^[A-Za-z0-9-]{2,15}$/', $data['kode_mk'])) {
                $errors[] = 'Kode MK harus 2-15 huruf atau angka.';
            }
            if (strlen($data['nama_mk']) < 3 || strlen($data['nama_mk']) > 100) {
                $errors[] = 'Nama harus 3-100 karakter.';
            }
            if (filter_var($data['sks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 6]]) === false) {
                $errors[] = 'SKS harus angka 1-6.';
            }
            if (filter_var($data['semester'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 8]]) === false) {
                $errors[] = 'Semester harus angka 1-8.';
            }

            if (!$errors) {
                try {
                    $isEdit ? $this->model->update($data) : $this->model->create($data);
                    header('Location: index.php?action=mk');
                    exit;
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                    $errors[] = 'Kode MK sudah dipakai.';
                }
            }
        }

        require __DIR__ . '/../Views/mk/form.php';
    }
}