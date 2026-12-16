<?php
// Password bawaan dari database/laundryku.sql, hanya berlaku sementara.
const PASSWORD_BAWAAN = ['pemilik123', 'karyawan123'];

function user() { return $_SESSION['user'] ?? null; }
function require_login() {
    if (!user()) { redirect('auth/login'); }
    if (!empty($_SESSION['wajib_ganti']) && ROUTE !== 'auth/ganti-password') { redirect('auth/ganti-password'); }
}
function require_owner() {
    require_login();
    if (user()['peran'] !== 'Pemilik') { http_response_code(403); exit('Halaman ini khusus pemilik.'); }
}
