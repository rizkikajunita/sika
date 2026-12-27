<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa - SIKA MVC</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Edit Mahasiswa</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?action=edit&amp;nim=<?= e(urlencode($data['nim'])) ?>">
        <?= Auth::field() ?>
        <p>NIM<br><input value="<?= e($data['nim']) ?>" readonly></p>
        <p>Nama<br><input name="nama" value="<?= e($data['nama']) ?>" minlength="3" required></p>
        <p>Email<br><input type="email" name="email" value="<?= e($data['email']) ?>" required></p>
        <p>Angkatan<br><input type="number" name="angkatan" value="<?= e((string) $data['angkatan']) ?>" min="2000" max="2100" required></p>
        <p>Program Studi<br>
            <select name="id_prodi" required>
                <?php foreach ($prodi as $p): ?>
                    <option value="<?= e((string) $p['id_prodi']) ?>" <?= (string) $data['id_prodi'] === (string) $p['id_prodi'] ? 'selected' : '' ?>>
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