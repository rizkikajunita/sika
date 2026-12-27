<?php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Models/MahasiswaModel.php';
require_once __DIR__ . '/../app/Models/DosenModel.php';
require_once __DIR__ . '/../app/Models/MataKuliahModel.php';
require_once __DIR__ . '/../app/Models/KrsModel.php';
require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/DosenController.php';
require_once __DIR__ . '/../app/Controllers/MataKuliahController.php';
require_once __DIR__ . '/../app/Controllers/KrsController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/ProfilController.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

Auth::start();

try {
    $config = require __DIR__ . '/../config/config.php';
    $db = new Database($config);
    $controller = new MahasiswaController(new MahasiswaModel($db->pdo()));
    $dashboard = new DashboardController($db->pdo());
    $dosen = new DosenController(new DosenModel($db->pdo()));
    $mk = new MataKuliahController(new MataKuliahModel($db->pdo()));
    $krs = new KrsController(new KrsModel($db->pdo()));
    $auth = new AuthController($db->pdo());
    $profil = new ProfilController($db->pdo());

    $action = $_GET['action'] ?? 'dashboard';

    // siapa boleh membuka halaman apa
    $semua = ['admin', 'dosen', 'mahasiswa'];
    $baca = ['admin', 'dosen'];
    $access = [
        'dashboard' => $semua, 'mk' => $semua,
        'index' => $baca, 'dosen' => $baca, 'krs' => $baca,
        'profil' => ['mahasiswa'],
    ];
    foreach (['create', 'edit', 'delete', 'dosen_create', 'dosen_edit', 'dosen_delete',
              'mk_create', 'mk_edit', 'mk_delete', 'krs_delete'] as $a) {
        $access[$a] = ['admin'];
    }
    if ($action === 'krs' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $access['krs'] = ['admin'];
    }
    if (isset($access[$action])) {
        Auth::requireRole(...$access[$action]);
    }
    Auth::checkCsrf();

    switch ($action) {
        case 'login':        $auth->login(); break;
        case 'logout':       $auth->logout(); break;
        case 'index':        $controller->index(); break;
        case 'create':       $controller->create(); break;
        case 'edit':         $controller->edit(); break;
        case 'delete':       $controller->delete(); break;
        case 'dashboard':    $dashboard->index(); break;
        case 'dosen':        $dosen->index(); break;
        case 'dosen_create': $dosen->create(); break;
        case 'dosen_edit':   $dosen->edit(); break;
        case 'dosen_delete': $dosen->delete(); break;
        case 'mk':           $mk->index(); break;
        case 'mk_create':    $mk->create(); break;
        case 'mk_edit':      $mk->edit(); break;
        case 'mk_delete':    $mk->delete(); break;
        case 'krs':          $krs->index(); break;
        case 'krs_delete':   $krs->delete(); break;
        case 'profil':       $profil->index(); break;
        default:
            http_response_code(404);
            echo 'Halaman tidak ditemukan.';
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    echo 'Terjadi kesalahan pada database.';
}