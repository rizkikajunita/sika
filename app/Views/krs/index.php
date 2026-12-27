<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KRS - SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { max-width: 900px !important; margin: 0 auto !important; padding: 25px !important; }
        form { margin-bottom: 25px; }
        table { width: 100% !important; }
        h1 + p { max-width: 420px; margin: 0 auto 15px !important; }
    </style>
</head>
<body>
    <?php $admin = Auth::user()['role'] === 'admin'; ?>
    <h1>Data KRS</h1>
    <p>
        <a href="index.php?action=dashboard" style="display:inline-block; background:#c81e93; color:#fff; padding:8px 16px; border-radius:6px; text-decoration:none;">Dashboard</a>
    </p>

    <?php foreach ($errors as $error): ?>
        <p style="color:#c62828; font-weight:bold; text-align:center;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <?php if ($admin): ?>
    <form method="post" action="index.php?action=krs">
        <?= Auth::field() ?>
        <p>Mahasiswa<br>
            <select name="nim" required>
                <option value="">-- pilih --</option>
                <?php foreach ($mahasiswa as $m): ?>
                <option value="<?= e($m['nim']) ?>" <?= $data['nim'] === $m['nim'] ? 'selected' : '' ?>><?= e($m['nim'] . ' - ' . $m['nama']) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Mata Kuliah<br>
            <select name="kode_mk" required>
                <option value="">-- pilih --</option>
                <?php foreach ($mataKuliah as $mk): ?>
                <option value="<?= e($mk['kode_mk']) ?>" <?= $data['kode_mk'] === $mk['kode_mk'] ? 'selected' : '' ?>><?= e($mk['kode_mk'] . ' - ' . $mk['nama_mk']) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Tahun Akademik<br><input name="tahun_akademik" value="<?= e($data['tahun_akademik']) ?>" required></p>
        <p>Semester<br>
            <select name="semester_ambil">
                <option <?= $data['semester_ambil'] === 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                <option <?= $data['semester_ambil'] === 'Genap' ? 'selected' : '' ?>>Genap</option>
            </select>
        </p>
        <button type="submit">Simpan KRS</button>
    </form>
    <?php endif; ?>

    <table>
        <tr><th>NIM</th><th>Nama</th><th>Mata Kuliah</th><th>Tahun</th><th>Semester</th><?php if ($admin): ?><th>Aksi</th><?php endif; ?></tr>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= e($row['nim']) ?></td>
            <td><?= e($row['nama']) ?></td>
            <td><?= e($row['kode_mk'] . ' - ' . $row['nama_mk']) ?></td>
            <td><?= e($row['tahun_akademik']) ?></td>
            <td><?= e($row['semester_ambil']) ?></td>
            <?php if ($admin): ?>
            <td>
                <form method="post" action="index.php?action=krs_delete" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                    <?= Auth::field() ?>
                    <input type="hidden" name="id_krs" value="<?= (int) $row['id_krs'] ?>">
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