<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya - SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Profil Saya</h1>
    <p>
        <a href="index.php?action=dashboard" style="display:inline-block; background:#c81e93; color:#fff; padding:8px 16px; border-radius:6px; text-decoration:none;">Dashboard</a>
    </p>

    <table>
        <tr><th>Data</th><th>Isi</th></tr>
        <tr><td>NIM</td><td><?= e($profil['nim']) ?></td></tr>
        <tr><td>Nama</td><td><?= e($profil['nama']) ?></td></tr>
        <tr><td>Email</td><td><?= e($profil['email']) ?></td></tr>
        <tr><td>Angkatan</td><td><?= e((string) $profil['angkatan']) ?></td></tr>
        <tr><td>Program Studi</td><td><?= e($profil['nama_prodi']) ?></td></tr>
    </table>

    <h2>KRS Saya</h2>
    <table>
        <tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Tahun</th><th>Semester</th></tr>
        <?php foreach ($krs as $row): ?>
        <tr>
            <td><?= e($row['kode_mk']) ?></td>
            <td><?= e($row['nama_mk']) ?></td>
            <td><?= (int) $row['sks'] ?></td>
            <td><?= e($row['tahun_akademik']) ?></td>
            <td><?= e($row['semester_ambil']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$krs): ?>
        <tr><td colspan="5">Belum ada KRS.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>