<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mata Kuliah - SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        h1 + p a {
            display: inline-block;
            background: #c81e93;
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <?php $admin = Auth::user()['role'] === 'admin'; ?>
    <h1>Data Mata Kuliah</h1>
    <p>
        <a href="index.php?action=dashboard">Dashboard</a>
        <?php if ($admin): ?><a href="index.php?action=mk_create">+ Tambah Mata Kuliah</a><?php endif; ?>
    </p>
    <table>
        <tr><th>Kode</th><th>Nama</th><th>SKS</th><th>Semester</th><?php if ($admin): ?><th>Aksi</th><?php endif; ?></tr>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= e($row['kode_mk']) ?></td>
            <td><?= e($row['nama_mk']) ?></td>
            <td><?= (int) $row['sks'] ?></td>
            <td><?= (int) $row['semester'] ?></td>
            <?php if ($admin): ?>
            <td>
                <a href="index.php?action=mk_edit&kode_mk=<?= urlencode($row['kode_mk']) ?>">Edit</a>
                <form method="post" action="index.php?action=mk_delete" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                    <?= Auth::field() ?>
                    <input type="hidden" name="kode_mk" value="<?= e($row['kode_mk']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
<script src="assets/js/java.js"></script>
</html>
