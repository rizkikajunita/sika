<?php

$config = require __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/MahasiswaModel.php';

try {
    $db = new Database($config);
    $model = new MahasiswaModel($db->pdo());

    echo '<pre>';
    echo htmlspecialchars(print_r($model->all(), true));
    echo htmlspecialchars(print_r($model->find('TI22250011'), true));
    echo '</pre>';
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo 'Query gagal.';
}