<?php
require_once '../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function input(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

$prodi = $pdo->query('SELECT id_prodi, nama_prodi FROM prodi ORDER BY nama_prodi')->fetchAll();

$errors = [];
$nim = input('nim');
$nama = input('nama');
$email = input('email');
$angkatan = input('angkatan');
$idProdi = input('id_prodi');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nim === '') {
        $errors[] = 'NIM wajib diisi.';
    }
    if (mb_strlen($nama) < 3) {
        $errors[] = 'Nama minimal 3 karakter.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (!filter_var($angkatan, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 2000, 'max_range' => 2100]
    ])) {
        $errors[] = 'Angkatan tidak valid.';
    }
    if (!in_array($idProdi, array_map('strval', array_column($prodi, 'id_prodi')), true)) {
        $errors[] = 'Program studi tidak valid.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO mahasiswa (nim, nama, email, angkatan, id_prodi)
                 VALUES (:nim, :nama, :email, :angkatan, :id_prodi)'
            );
            $stmt->execute([
                'nim' => $nim,
                'nama' => $nama,
                'email' => $email,
                'angkatan' => $angkatan,
                'id_prodi' => $idProdi,
            ]);
            header('Location: index.php?status=tambah');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errors[] = 'NIM atau email sudah digunakan.';
            } else {
                error_log($ex->getMessage());
                $errors[] = 'Data gagal disimpan.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa - SIKA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Tambah Mahasiswa</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" >
        <p>NIM<br><input name="nim" value="<?= e($nim) ?>" required></p>
        <p>Nama<br><input name="nama" value="<?= e($nama) ?>" minlength="3" required></p>
        <p>Email<br><input type="email" name="email" value="<?= e($email) ?>" required></p>
        <p>Angkatan<br><input type="number" name="angkatan" value="<?= e($angkatan) ?>" min="2000" max="2100" required></p>
        <p>Program Studi<br>
            <select name="id_prodi" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($prodi as $p): ?>
                    <option value="<?= e((string) $p['id_prodi']) ?>" <?= $idProdi === (string) $p['id_prodi'] ? 'selected' : '' ?>>
                        <?= e($p['nama_prodi']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>