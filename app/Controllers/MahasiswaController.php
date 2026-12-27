<?php

class MahasiswaController
{
    public function __construct(private MahasiswaModel $model) {}

    public function index(): void
    {
        $mahasiswa = $this->model->all();
        $status = $this->input($_GET, 'status');
        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    public function create(): void
    {
        $prodi = $this->model->allProdi();
        $errors = [];
        $data = ['nim' => '', 'nama' => '', 'email' => '', 'angkatan' => '', 'id_prodi' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (array_keys($data) as $key) {
                $data[$key] = $this->input($_POST, $key);
            }
            $errors = $this->validate($data, $prodi);

            if (!$errors) {
                try {
                    $this->model->create($data);
                    $this->redirect('tambah');
                } catch (PDOException $e) {
                    $errors[] = $this->pesanError($e);
                }
            }
        }

        require __DIR__ . '/../Views/mahasiswa/create.php';
    }

    public function edit(): void
    {
        $nim = $this->input($_GET, 'nim');
        $data = $this->model->find($nim);

        if (!$data) {
            http_response_code(404);
            exit('Data mahasiswa tidak ditemukan.');
        }

        $prodi = $this->model->allProdi();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (['nama', 'email', 'angkatan', 'id_prodi'] as $key) {
                $data[$key] = $this->input($_POST, $key);
            }
            $errors = $this->validate($data, $prodi);

            if (!$errors) {
                try {
                    $this->model->update($data);
                    $this->redirect('ubah');
                } catch (PDOException $e) {
                    $errors[] = $this->pesanError($e);
                }
            }
        }

        require __DIR__ . '/../Views/mahasiswa/edit.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }

        $nim = $this->input($_POST, 'nim');

        if ($nim === '') {
            http_response_code(400);
            exit('NIM tidak valid.');
        }

        if (!$this->model->delete($nim)) {
            http_response_code(404);
            exit('Data mahasiswa tidak ditemukan.');
        }

        $this->redirect('hapus');
    }

    private function input(array $source, string $key): string
    {
        $value = $source[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    private function validate(array $data, array $prodi): array
    {
        $errors = [];
        if ($data['nim'] === '') {
            $errors[] = 'NIM wajib diisi.';
        }
        if (mb_strlen($data['nama']) < 3) {
            $errors[] = 'Nama minimal 3 karakter.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        if (!filter_var($data['angkatan'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 2000, 'max_range' => 2100],
        ])) {
            $errors[] = 'Angkatan tidak valid.';
        }
        $daftarId = array_map('strval', array_column($prodi, 'id_prodi'));
        if (!in_array((string) $data['id_prodi'], $daftarId, true)) {
            $errors[] = 'Program studi tidak valid.';
        }
        return $errors;
    }

    private function pesanError(PDOException $e): string
    {
        if ($e->getCode() === '23000') {
            return 'NIM atau email sudah digunakan.';
        }
        error_log($e->getMessage());
        return 'Data gagal disimpan.';
    }

    private function redirect(string $status): void
    {
        header('Location: index.php?action=index&status=' . $status);
        exit;
    }
}