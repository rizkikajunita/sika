<?php

class KrsController
{
    public function __construct(private KrsModel $model) {}

    public function index(): void
    {
        $errors = [];
        $data = ['nim' => '', 'kode_mk' => '', 'tahun_akademik' => '2026/2027', 'semester_ambil' => 'Ganjil'];
        $mahasiswa = $this->model->mahasiswa();
        $mataKuliah = $this->model->mataKuliah();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (array_keys($data) as $key) {
                $data[$key] = trim($_POST[$key] ?? '');
            }

            if (!in_array($data['nim'], array_column($mahasiswa, 'nim'), true)) {
                $errors[] = 'Pilih mahasiswa yang valid.';
            }
            if (!in_array($data['kode_mk'], array_column($mataKuliah, 'kode_mk'), true)) {
                $errors[] = 'Pilih mata kuliah yang valid.';
            }
            if (!preg_match('/^(\d{4})\/(\d{4})$/', $data['tahun_akademik'], $m) || (int) $m[2] !== (int) $m[1] + 1) {
                $errors[] = 'Tahun akademik harus seperti 2026/2027.';
            }
            if (!in_array($data['semester_ambil'], ['Ganjil', 'Genap'], true)) {
                $errors[] = 'Semester harus Ganjil atau Genap.';
            }

            if (!$errors) {
                try {
                    $this->model->create($data);
                    header('Location: index.php?action=krs');
                    exit;
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                    $errors[] = 'KRS ini sudah ada, tidak boleh ganda.';
                }
            }
        }

        $rows = $this->model->all();
        require __DIR__ . '/../Views/krs/index.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method tidak diizinkan.';
            return;
        }
        $this->model->delete((int) ($_POST['id_krs'] ?? 0));
        header('Location: index.php?action=krs');
        exit;
    }
}