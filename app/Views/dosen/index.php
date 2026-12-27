<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Dosen - SIKA</title>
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
    <h1>Data Dosen</h1>
    <p>
        <a href="index.php?action=dashboard">Dashboard</a>
        <?php if ($admin): ?><a href="index.php?action=dosen_create">+ Tambah Dosen</a><?php endif; ?>
    </p>
    <table>
        <tr><th>NIDN</th><th>Nama</th><th>Email</th><?php if ($admin): ?><th>Aksi</th><?php endif; ?></tr>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= e($row['nidn']) ?></td>
            <td><?= e($row['nama']) ?></td>
            <td><?= e($row['email']) ?></td>
            <?php if ($admin): ?>
            <td>
                <a href="index.php?action=dosen_edit&nidn=<?= urlencode($row['nidn']) ?>">Edit</a>
                <form method="post" action="index.php?action=dosen_delete" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                    <?= Auth::field() ?>
                    <input type="hidden" name="nidn" value="<?= e($row['nidn']) ?>">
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