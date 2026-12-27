<?php
require_once '../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function input(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

$nim = input($_GET, 'nim');
$stmt = $pdo->prepare('SELECT nim, nama, email, angkatan, id_prodi FROM mahasiswa WHERE nim = :nim');
$stmt->execute(['nim' => $nim]);
$data = $stmt->fetch();

if (!$data) {
    http_response_code(404);
    exit('Data mahasiswa tidak ditemukan.');
}

$prodi = $pdo->query('SELECT id_prodi, nama_prodi FROM prodi ORDER BY nama_prodi')->fetchAll();

$errors = [];
$nama = (string) $data['nama'];
$email = (string) $data['email'];
$angkatan = (string) $data['angkatan'];
$idProdi = (string) $data['id_prodi'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = input($_POST, 'nama');
    $email = input($_POST, 'email');
    $angkatan = input($_POST, 'angkatan');
    $idProdi = input($_POST, 'id_prodi');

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
                'UPDATE mahasiswa
                 SET nama = :nama, email = :email, angkatan = :angkatan, id_prodi = :id_prodi
                 WHERE nim = :nim'
            );
            $stmt->execute([
                'nama' => $nama,
                'email' => $email,
                'angkatan' => $angkatan,
                'id_prodi' => $idProdi,
                'nim' => $nim,
            ]);
            header('Location: index.php?status=ubah');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errors[] = 'Email sudah digunakan.';
            } else {
                error_log($ex->getMessage());
                $errors[] = 'Data gagal diubah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa - SIKA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Edit Mahasiswa</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>NIM<br><input value="<?= e((string) $data['nim']) ?>" readonly></p>
        <p>Nama<br><input name="nama" value="<?= e($nama) ?>" minlength="3" required></p>
        <p>Email<br><input type="email" name="email" value="<?= e($email) ?>" required></p>
        <p>Angkatan<br><input type="number" name="angkatan" value="<?= e($angkatan) ?>" min="2000" max="2100" required></p>
        <p>Program Studi<br>
            <select name="id_prodi" required>
                <?php foreach ($prodi as $p): ?>
                    <option value="<?= e((string) $p['id_prodi']) ?>" <?= $idProdi === (string) $p['id_prodi'] ? 'selected' : '' ?>>
                        <?= e($p['nama_prodi']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>