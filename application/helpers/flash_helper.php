<?php
// $tipe: 'ok' (hijau) atau 'err' (merah). Tanpa argumen: ambil pesan lalu hapus.
function flash($pesan = null, $tipe = 'ok') {
    if ($pesan !== null) { $_SESSION['flash'] = ['pesan' => $pesan, 'tipe' => $tipe]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
