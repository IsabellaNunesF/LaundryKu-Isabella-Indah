<?php
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : '-'; }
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
