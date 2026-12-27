<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php $role = Auth::user()['role']; ?>
    <h1>Dashboard SIKA</h1>
    <form method="post" action="index.php?action=logout" style="all:unset; display:block; margin-bottom:15px;">
        <?= Auth::field() ?>
        Masuk sebagai <b><?= e(Auth::user()['username']) ?></b> (<?= e($role) ?>)
        <button type="submit">Logout</button>
    </form>

    <?php if ($role === 'mahasiswa'): ?>
<p><a href="index.php?action=profil" style="display:inline-block; background:#c81e93; color:#fff; padding:8px 16px; border-radius:6px; text-decoration:none;">Lihat Profil dan KRS Saya</a></p>    <?php endif; ?>

    <table>
        <tr><th>Data</th><th>Jumlah</th><th>Aksi</th></tr>
        <?php foreach ($counts as $label => [$action, $total]): ?>
        <tr>
            <td><?= e($label) ?></td>
            <td><?= $total ?></td>
            <td>
                <?php if ($action && ($role !== 'mahasiswa' || $action === 'mk')): ?>
                    <a href="index.php?action=<?= e($action) ?>">Buka</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>