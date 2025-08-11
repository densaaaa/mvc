<?php
require_once __DIR__ . '/../app/controllers/BukuController.php';

$controller = new BukuController();

$action = $_GET['action'] ?? 'index';

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "Halaman tidak ditemukan.";
}
