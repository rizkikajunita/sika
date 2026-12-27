<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Dosen - SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1><?= $isEdit ? 'Edit Dosen' : 'Tambah Dosen' ?></h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:#c62828; font-weight:bold; text-align:center;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?action=<?= $isEdit ? 'dosen_edit&nidn=' . urlencode($data['nidn']) : 'dosen_create' ?>">
        <?= Auth::field() ?>
        <p>NIDN<br><input name="nidn" value="<?= e($data['nidn']) ?>" <?= $isEdit ? 'readonly' : 'required' ?>></p>
        <p>Nama<br><input name="nama" value="<?= e($data['nama']) ?>" required></p>
        <p>Email<br><input type="email" name="email" value="<?= e($data['email']) ?>" required></p>
        <button type="submit">Simpan</button>
        <a href="index.php?action=dosen">Batal</a>
    </form>
</body>
</html>