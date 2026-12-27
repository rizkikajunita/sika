<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Mata Kuliah - SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1><?= $isEdit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' ?></h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:#c62828; font-weight:bold; text-align:center;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?action=<?= $isEdit ? 'mk_edit&kode_mk=' . urlencode($data['kode_mk']) : 'mk_create' ?>">
        <?= Auth::field() ?>
        <p>Kode MK<br><input name="kode_mk" value="<?= e($data['kode_mk']) ?>" <?= $isEdit ? 'readonly' : 'required' ?>></p>
        <p>Nama Mata Kuliah<br><input name="nama_mk" value="<?= e($data['nama_mk']) ?>" required></p>
        <p>SKS<br><input type="number" name="sks" min="1" max="6" value="<?= e((string) $data['sks']) ?>" required></p>
        <p>Semester<br><input type="number" name="semester" min="1" max="8" value="<?= e((string) $data['semester']) ?>" required></p>
        <button type="submit">Simpan</button>
        <a href="index.php?action=mk">Batal</a>
    </form>
</body>
</html>