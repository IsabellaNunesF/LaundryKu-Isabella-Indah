<?php

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : '-'; }
function user() { return $_SESSION['user'] ?? null; }

// Password bawaan dari database/laundryku.sql, hanya berlaku sementara.
const PASSWORD_BAWAAN = ['pemilik123', 'karyawan123'];

function require_login() {
    if (!user()) { redirect('login'); }
    if (!empty($_SESSION['wajib_ganti']) && ($_GET['r'] ?? '') !== 'ganti_password') { redirect('ganti_password'); }
}
function require_owner() {
    require_login();
    if (user()['peran'] !== 'Pemilik') { http_response_code(403); exit('Halaman ini khusus pemilik.'); }
}
function flash($pesan = null) {
    if ($pesan !== null) { $_SESSION['flash'] = $pesan; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function base_url_track() {
    global $BASE_URL_TRACK;
    if ($BASE_URL_TRACK) return rtrim($BASE_URL_TRACK, '/');
    $skema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $skema . '://' . $_SERVER['HTTP_HOST'] . $dir;
}
function link_tracking($token) { return base_url_track() . '/track.php?t=' . $token; }

// Nomor HP ke format wa.me (08xx menjadi 628xx)
function wa_nomor($no) {
    $n = preg_replace('/\D/', '', (string)$no);
    if (strpos($n, '0') === 0) $n = '62' . substr($n, 1);
    return $n;
}
function wa_link($no, $pesan) {
    return 'https://wa.me/' . wa_nomor($no) . '?text=' . rawurlencode($pesan);
}
const STATUS_LIST = ['Diterima', 'Diproses', 'Selesai', 'Diambil', 'Diantar'];

function csrf_token() { return $_SESSION['csrf'] ?? ($_SESSION['csrf'] = bin2hex(random_bytes(32))); }
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function cek_csrf() {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(403);
        exit('Form kedaluwarsa atau file terlalu besar. Kembali, muat ulang halaman, lalu coba lagi.');
    }
}

function redirect($route) { header('Location: index.php?r=' . $route); exit; }

// Tampilkan view. Kalau $judul diisi, view dibungkus header dan footer.
function view($__view, array $__data = []) {
    extract($__data);
    if (isset($judul)) require ROOT . '/app/views/layout/header.php';
    require ROOT . '/app/views/' . $__view . '.php';
    if (isset($judul)) require ROOT . '/app/views/layout/footer.php';
}
