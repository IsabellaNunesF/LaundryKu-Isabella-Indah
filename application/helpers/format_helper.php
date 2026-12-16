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
// Activity diagram: Diterima, Diproses, Selesai, lalu Diambil atau Diantar. Pemilik bebas, untuk koreksi.
function status_pilihan($sekarang) {
    if (user()['peran'] === 'Pemilik') return STATUS_LIST;
    $lanjut = ['Diterima' => ['Diproses'], 'Diproses' => ['Selesai'], 'Selesai' => ['Diambil', 'Diantar']];
    return [$sekarang, ...($lanjut[$sekarang] ?? [])];
}
function tanggal_valid($s, $format = 'Y-m-d') {
    $d = is_string($s) ? DateTime::createFromFormat('!' . $format, $s) : false;
    return $d && $d->format($format) === $s;
}
// Panjang teks tidak boleh melebihi ukuran kolom database.
function terlalu_panjang(array $isian) {
    foreach ($isian as [$teks, $maks]) if (mb_strlen($teks) > $maks) return true;
    return false;
}
const STATUS_LIST = ['Diterima', 'Diproses', 'Selesai', 'Diambil', 'Diantar'];
