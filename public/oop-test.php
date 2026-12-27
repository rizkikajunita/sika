<?php

require_once __DIR__ . '/../app/Entities/Mahasiswa.php';
require_once __DIR__ . '/../app/Entities/Dosen.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$mahasiswa = [
    new Mahasiswa('24010001', 'Ayu Lestari', 'ayu@example.com', 2025),
    new Mahasiswa('24010002', 'Budi Santoso', 'budi@example.com', 2024),
];

$dosen = [
    new Dosen('0801010001', 'Dosen Contoh Satu', 'dosen1@example.com'),
    new Dosen('0801010002', 'Dosen Contoh Dua', 'dosen2@example.com'),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengujian OOP - SIKA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Pengujian OOP SIKA</h1>

    <h2>Mahasiswa</h2>
    <?php foreach ($mahasiswa as $m): ?>
        <p><?= e($m->labelIdentitas()) ?><br>Email: <?= e($m->getEmail()) ?></p>
    <?php endforeach; ?>

    <h2>Dosen</h2>
    <?php foreach ($dosen as $d): ?>
        <p><?= e($d->labelIdentitas()) ?><br>Email: <?= e($d->getEmail()) ?></p>
    <?php endforeach; ?>
</body>
</html>