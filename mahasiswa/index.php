<?php
require_once '../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$messages = [
    'tambah' => 'Data mahasiswa berhasil ditambahkan.',
    'ubah' => 'Data mahasiswa berhasil diperbarui.',
    'hapus'  => 'Data mahasiswa berhasil dihapus.',
];
$status = $_GET['status'] ?? '';

$mahasiswa = $pdo->query(
    'SELECT m.nim, m.nama, m.email, m.angkatan, p.kode_prodi, p.nama_prodi
     FROM mahasiswa AS m
     JOIN prodi AS p ON m.id_prodi = p.id_prodi
     ORDER BY m.nim'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa - SIKA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Data Mahasiswa SIKA</h1>

    <?php if (is_string($status) && isset($messages[$status])): ?>
        <p style="color:green"><?= e($messages[$status]) ?></p>
    <?php endif; ?>

    <p><a href="tambah.php">+ Tambah Mahasiswa</a></p>

    <?php if (!$mahasiswa): ?>
        <p>Belum ada data mahasiswa.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Angkatan</th>
                <th>Program Studi</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($mahasiswa as $m): ?>
                <tr>
                    <td><?= e($m['nim']) ?></td>
                    <td><?= e($m['nama']) ?></td>
                    <td><?= e($m['email']) ?></td>
                    <td><?= e((string) $m['angkatan']) ?></td>
                    <td><?= e($m['kode_prodi'] . ' - ' . $m['nama_prodi']) ?></td>
                    <td>
    <a href="edit.php?nim=<?= e(urlencode($m['nim'])) ?>">Edit</a>
    <form action="hapus.php" method="post" style="display:inline"
          onsubmit="return confirm('Yakin ingin menghapus data ini?');">
        <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
        <button type="submit">Hapus</button>
    </form>
</td>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>