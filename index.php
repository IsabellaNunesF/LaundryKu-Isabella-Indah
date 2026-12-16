<?php
// Front controller: semua halaman lewat sini, contoh index.php?r=order/detail&no=...
define('ROOT', __DIR__);
// Detail error masuk ke log server, tidak ditampilkan ke browser.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(function ($e) {
    error_log($e);
    http_response_code(500);
    echo 'Terjadi kesalahan di server. Silakan coba lagi.';
});
require ROOT . '/config/koneksi.php';
require ROOT . '/app/core/helpers.php';
spl_autoload_register(function ($kelas) {
    foreach (['models', 'controllers'] as $dir) {
        $file = ROOT . "/app/$dir/$kelas.php";
        if (is_file($file)) { require $file; return; }
    }
});

$rute = [
    'home'         => ['HomeController', 'index'],
    'login'        => ['AuthController', 'login'],
    'logout'       => ['AuthController', 'logout'],
    'ganti_password' => ['AuthController', 'gantiPassword'],
    'order/baru'   => ['OrderController', 'baru'],
    'order/daftar' => ['OrderController', 'daftar'],
    'order/detail' => ['OrderController', 'detail'],
    'order/status' => ['OrderController', 'status'],
    'pelanggan'    => ['PelangganController', 'index'],
    'layanan'      => ['LayananController', 'index'],
    'antar_jemput' => ['AntarJemputController', 'index'],
    'laporan'      => ['LaporanController', 'index'],
    'pengguna'     => ['PenggunaController', 'index'],
    'track'        => ['TrackController', 'index'],
];
$r = $_GET['r'] ?? 'home';
if (!is_string($r) || !isset($rute[$r])) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
if ($r !== 'track') { // halaman pelanggan tidak memakai sesi
    session_start();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') cek_csrf();
}

[$kelas, $aksi] = $rute[$r];
(new $kelas($pdo))->$aksi();
