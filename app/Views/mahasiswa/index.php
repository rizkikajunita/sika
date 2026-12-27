<?php
$messages = [
    'tambah' => 'Data mahasiswa berhasil ditambahkan.',
    'ubah'   => 'Data mahasiswa berhasil diperbarui.',
    'hapus'  => 'Data mahasiswa berhasil dihapus.',
];
$admin = Auth::user()['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa - SIKA MVC</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Data Mahasiswa SIKA</h1>

    <?php if (isset($messages[$status])): ?>
        <p style="color:green"><?= e($messages[$status]) ?></p>
    <?php endif; ?>

    <p>
        <a href="index.php?action=dashboard" style="display:inline-block; background:#c81e93; color:#fff; padding:8px 16px; border-radius:6px; text-decoration:none; margin-right:8px;">Dashboard</a>
        <?php if ($admin): ?><a href="index.php?action=create">+ Tambah Mahasiswa</a><?php endif; ?>
    </p>

    <input id="cari" placeholder="Cari NIM, nama, atau prodi..." style="display:block; width:100%; max-width:350px; padding:10px; margin-bottom:12px; border:1px solid #c81e93; border-radius:6px;">

    <table>
        <tr>
            <th>NIM</th><th>Nama</th><th>Email</th>
            <th>Angkatan</th><th>Program Studi</th><?php if ($admin): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php foreach ($mahasiswa as $m): ?>
        <tr>
            <td><?= e($m['nim']) ?></td>
            <td><?= e($m['nama']) ?></td>
            <td><?= e($m['email']) ?></td>
            <td><?= e((string) $m['angkatan']) ?></td>
            <td><?= e($m['kode_prodi'] . ' - ' . $m['nama_prodi']) ?></td>
            <?php if ($admin): ?>
            <td>
                <a href="index.php?action=edit&amp;nim=<?= e(urlencode($m['nim'])) ?>">Edit</a>
                <form action="index.php?action=delete" method="post" style="display:inline"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <?= Auth::field() ?>
                    <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>

    <script>
    const cari = document.getElementById('cari');
    cari.addEventListener('input', function () {
        const kata = cari.value.toLowerCase();
        document.querySelectorAll('table tr').forEach(function (baris, i) {
            if (i > 0) {
                baris.style.display = baris.textContent.toLowerCase().includes(kata) ? '' : 'none';
            }
        });
    });
    </script>
</body>
<script src="assets/js/java.js"></script>
</html>