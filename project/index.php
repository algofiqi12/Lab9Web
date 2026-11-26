<?php
// index.php - titik masuk aplikasi (router)
session_start();

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

// daftar rute yang boleh diakses (whitelist)
$routes = [
    'dashboard'   => __DIR__ . '/views/dashboard.php',
    'about'       => __DIR__ . '/views/about.php',
    'user/list'   => __DIR__ . '/modules/user/list.php',
    'user/add'    => __DIR__ . '/modules/user/add.php',
    'user/edit'   => __DIR__ . '/modules/user/edit.php',
    'user/delete' => __DIR__ . '/modules/user/delete.php',
    'auth/login'  => __DIR__ . '/modules/auth/login.php',
    'auth/logout' => __DIR__ . '/modules/auth/logout.php',
];

// rute yang hanya boleh dibuka setelah login
$butuhLogin = ['user/list', 'user/add', 'user/edit', 'user/delete'];

$page = $_GET['page'] ?? 'dashboard';

if (is_string($page)) {
    $page = trim($page, " /");
    if ($page === '') $page = 'dashboard';
}

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $page = '404';
    $contentFile = __DIR__ . '/views/404.php';
} else {
    if (in_array($page, $butuhLogin) && !sudahLogin()) {
        setFlash('gagal', 'Silakan login terlebih dahulu.');
        redirect('auth/login');
    }
    $contentFile = $routes[$page];
}

// konten dijalankan dulu supaya modul bisa mengatur $judul atau melakukan redirect
ob_start();
require $contentFile;
$konten = ob_get_clean();

require_once __DIR__ . '/views/header.php';
echo $konten;
require_once __DIR__ . '/views/footer.php';
