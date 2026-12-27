<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa - SIKA MVC</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Tambah Mahasiswa</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?action=create">
        <?= Auth::field() ?>
        <p>NIM<br><input name="nim" value="<?= e($data['nim']) ?>" required></p>
        <p>Nama<br><input name="nama" value="<?= e($data['nama']) ?>" minlength="3" required></p>
        <p>Email<br><input type="email" name="email" value="<?= e($data['email']) ?>" required></p>
        <p>Angkatan<br><input type="number" name="angkatan" value="<?= e($data['angkatan']) ?>" min="2000" max="2100" required></p>
        <p>Program Studi<br>
            <select name="id_prodi" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($prodi as $p): ?>
                    <option value="<?= e((string) $p['id_prodi']) ?>" <?= $data['id_prodi'] === (string) $p['id_prodi'] ? 'selected' : '' ?>>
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