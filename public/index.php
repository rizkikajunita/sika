<?php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/MahasiswaModel.php';
require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

try {
    $config = require __DIR__ . '/../config/config.php';
    $db = new Database($config);
    $controller = new MahasiswaController(new MahasiswaModel($db->pdo()));

    $action = $_GET['action'] ?? 'index';

    switch ($action) {
        case 'index':  $controller->index(); break;
        case 'create': $controller->create(); break;
        case 'edit':   $controller->edit(); break;
        case 'delete': $controller->delete(); break;
        default:
            http_response_code(404);
            echo 'Halaman tidak ditemukan.';
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    echo 'Terjadi kesalahan pada database.';
}