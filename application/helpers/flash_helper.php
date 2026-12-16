<?php
function flash($pesan = null) {
    if ($pesan !== null) { $_SESSION['flash'] = $pesan; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
