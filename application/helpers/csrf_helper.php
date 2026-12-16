<?php
function csrf_token() { return $_SESSION['csrf'] ?? ($_SESSION['csrf'] = bin2hex(random_bytes(32))); }
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function tombol_hapus($url, $id = '') {
    return '<form method="post" action="' . h(site_url($url)) . '" style="display:inline" onsubmit="return confirm(\'Hapus data ini? Tidak bisa dibatalkan.\')">'
        . csrf_field() . '<input type="hidden" name="id" value="' . h($id) . '"><button class="btn btn-danger" style="background:#dd4b39">Hapus</button></form>';
}
function cek_csrf() {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(403);
        exit('Form kedaluwarsa atau file terlalu besar. Kembali, muat ulang halaman, lalu coba lagi.');
    }
}
