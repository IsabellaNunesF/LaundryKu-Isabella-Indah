<?php
// Password bawaan dari database/laundryku.sql, hanya berlaku sementara.
const PASSWORD_BAWAAN = ['pemilik123', 'karyawan123'];

function sidik($hash) { return hash('sha256', $hash); }
function user() { return $_SESSION['user'] ?? null; }
function require_login() {
    global $pdo;
    if (user()) {
        $s = $pdo->prepare("SELECT peran, password FROM pengguna WHERE id_pengguna=?"); $s->execute([user()['id']]);
        $p = $s->fetch();
        // sidik berbeda berarti password sudah diganti: sesi lama dikeluarkan
        if (!$p || !hash_equals(sidik($p['password']), user()['sidik'] ?? '')) unset($_SESSION['user']); else $_SESSION['user']['peran'] = $p['peran'];
    }
    if (!user()) { redirect('auth/login'); }
    if (!empty($_SESSION['wajib_ganti']) && ROUTE !== 'auth/ganti-password') { redirect('auth/ganti-password'); }
}
function require_owner() {
    require_login();
    if (user()['peran'] !== 'Pemilik') { http_response_code(403); exit('Halaman ini khusus pemilik.'); }
}
