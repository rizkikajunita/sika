<?php
$messages = [
    'tambah' => 'Data mahasiswa berhasil ditambahkan.',
    'ubah'   => 'Data mahasiswa berhasil diperbarui.',
    'hapus'  => 'Data mahasiswa berhasil dihapus.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa - SIKA MVC</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Data Mahasiswa SIKA</h1>

    <?php if (isset($messages[$status])): ?>
        <p style="color:green"><?= e($messages[$status]) ?></p>
    <?php endif; ?>

    <p><a href="index.php?action=create">+ Tambah Mahasiswa</a></p>

    <table>
        <tr>
            <th>NIM</th><th>Nama</th><th>Email</th>
            <th>Angkatan</th><th>Program Studi</th><th>Aksi</th>
        </tr>
        <?php foreach ($mahasiswa as $m): ?>
        <tr>
            <td><?= e($m['nim']) ?></td>
            <td><?= e($m['nama']) ?></td>
            <td><?= e($m['email']) ?></td>
            <td><?= e((string) $m['angkatan']) ?></td>
            <td><?= e($m['kode_prodi'] . ' - ' . $m['nama_prodi']) ?></td>
            <td>
                <a href="index.php?action=edit&amp;nim=<?= e(urlencode($m['nim'])) ?>">Edit</a>
                <form action="index.php?action=delete" method="post" style="display:inline"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>