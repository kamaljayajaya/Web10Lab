<?php
declare(strict_types=1);
session_start();

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
$baseUrl = BASE_URL === '' ? '' : BASE_URL;

require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Mobil.php';
require_once __DIR__ . '/class/Mahasiswa.php';
require_once __DIR__ . '/class/Produk.php';

$rawRoute = $_GET['route'] ?? '';
if ($rawRoute === '' && !empty($_SERVER['PATH_INFO'])) {
    $rawRoute = trim($_SERVER['PATH_INFO'], '/');
}
$route = trim((string)$rawRoute, '/');
if ($route === '') $route = 'dashboard/index';

$routes = [
    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',
    'mobil/index' => __DIR__ . '/module/mobil/index.php',
    'mahasiswa/index' => __DIR__ . '/module/mahasiswa/index.php',
    'produk/index' => __DIR__ . '/module/produk/index.php',
    'form-demo/index' => __DIR__ . '/module/form-demo/index.php',
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus' => __DIR__ . '/module/artikel/hapus.php',
];

$pageTitle = 'Dashboard Praktikum 10';
ob_start();
include __DIR__ . '/template/header.php';
if (isset($routes[$route])) {
    require $routes[$route];
} else {
    http_response_code(404);
    echo '<section class="card"><h1>404 - Halaman Tidak Ditemukan</h1><p>Route <b>' .
        htmlspecialchars($route, ENT_QUOTES, 'UTF-8') .
        '</b> tidak terdaftar pada whitelist aplikasi.</p><a class="btn" href="' .
        htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') . '/">Kembali ke Dashboard</a></section>';
}
include __DIR__ . '/template/footer.php';
