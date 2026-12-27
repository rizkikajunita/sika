<?php

if (PHP_SAPI !== 'cli') {
    exit('Hanya bisa dijalankan dari terminal.');
}

require_once __DIR__ . '/../app/Core/Database.php';

[, $username, $password, $role, $nim] = array_pad($argv, 5, null);

if (!$username || strlen((string) $password) < 8 || !in_array($role, ['admin', 'dosen', 'mahasiswa'], true) || ($role === 'mahasiswa' && !$nim)) {
    exit("Cara pakai: php tools/make-user.php username password(min 8) role [nim]\n");
}

$db = new Database(require __DIR__ . '/../config/config.php');
$stmt = $db->pdo()->prepare('INSERT INTO users (username, password_hash, role, nim) VALUES (?, ?, ?, ?)');
$stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role, $role === 'mahasiswa' ? $nim : null]);

echo "Akun $username berhasil dibuat.\n";