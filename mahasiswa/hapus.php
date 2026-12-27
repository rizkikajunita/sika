<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}

$nim = trim($_POST['nim'] ?? '');

if ($nim === '') {
    http_response_code(400);
    exit('NIM tidak valid.');
}

try {
    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE nim = :nim');
    $stmt->execute(['nim' => $nim]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Data gagal dihapus.');
}

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    exit('Data mahasiswa tidak ditemukan.');
}

header('Location: index.php?status=hapus');
exit;