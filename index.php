<?php
// Front controller: semua halaman lewat sini.
define('FCPATH', __DIR__ . '/');
define('APPPATH', FCPATH . 'application/');
define('SYSPATH', FCPATH . 'system/');

// Detail error masuk ke log server, tidak ditampilkan ke browser.
date_default_timezone_set('Asia/Jakarta'); // PHP di laptop memakai UTC, toko memakai WIB
ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(function ($e) {
    error_log($e);
    http_response_code(500);
    echo 'Terjadi kesalahan di server. Silakan coba lagi.';
});

require APPPATH . 'config/config.php';
require APPPATH . 'config/database.php';
foreach (['url', 'format', 'flash', 'csrf', 'auth'] as $nama) require APPPATH . "helpers/{$nama}_helper.php";
require SYSPATH . 'core/Controller.php';
require SYSPATH . 'core/Router.php';
spl_autoload_register(function ($kelas) {
    foreach (['models', 'controllers'] as $dir) {
        $file = APPPATH . "$dir/$kelas.php";
        if (is_file($file)) { require $file; return; }
    }
});

$route = [];
require APPPATH . 'config/routes.php';
$uri = $_GET['route'] ?? ($_SERVER['PATH_INFO'] ?? '');
$tujuan = is_string($uri) ? (new Router($route))->cari($uri) : null;
if (!$tujuan) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
define('ROUTE', trim($uri, '/'));
if (ROUTE !== 'lacak' && ROUTE !== 'profil') { // halaman publik tidak memakai sesi
    session_start();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') cek_csrf();
}

[$kelas, $aksi, $param] = $tujuan;
(new $kelas($pdo))->$aksi(...$param);
