<?php
function base_url($uri = '') { global $config; return $config['base_url'] . ltrim($uri, '/'); }
function site_url($uri = '') {
    global $config;
    $index = $config['index_page'] === '' ? '' : $config['index_page'] . '/';
    return $uri === '' ? base_url() : base_url($index . ltrim($uri, '/'));
}
function redirect($uri = '') { header('Location: ' . site_url($uri)); exit; }

// Link tracking harus alamat lengkap karena dikirim lewat WhatsApp.
function base_url_track() {
    global $BASE_URL_TRACK;
    if ($BASE_URL_TRACK) return rtrim($BASE_URL_TRACK, '/');
    $skema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $skema . '://' . $_SERVER['HTTP_HOST'] . rtrim(base_url(), '/');
}
function link_tracking($token) { return base_url_track() . '/track.php?t=' . $token; }
function link_profil() { return base_url_track() . '/profil.php'; }
