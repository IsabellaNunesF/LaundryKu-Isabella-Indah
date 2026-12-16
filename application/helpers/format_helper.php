<?php
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : '-'; }
function tgl_jam($d) { return $d ? date('d-m-Y H:i', strtotime($d)) : '-'; }
// Nomor HP ke format wa.me (08xx dan 8xx menjadi 628xx)
function wa_nomor($no) {
    $n = preg_replace('/\D/', '', (string)$no);
    if (strpos($n, '0') === 0) $n = '62' . substr($n, 1);
    elseif (strpos($n, '8') === 0) $n = '62' . $n;
    return $n;
}
function wa_link($no, $pesan) {
    return 'https://wa.me/' . wa_nomor($no) . '?text=' . rawurlencode($pesan);
}
// Contoh: "Rabu, 16 Des 26". Tanpa nama hari: "16 Des 26".
function tgl_nota($d, $hari = false) {
    $t = strtotime($d);
    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $teks = date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('y', $t);
    return $hari ? ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w', $t)] . ", $teks" : $teks;
}
function status_bayar($total, $dibayar) { return $dibayar >= $total ? 'LUNAS' : ($dibayar > 0 ? 'DP' : 'BELUM LUNAS'); }
function tanggal_valid($s, $format = 'Y-m-d') {
    $d = is_string($s) ? DateTime::createFromFormat('!' . $format, $s) : false;
    return $d && $d->format($format) === $s;
}
// Panjang teks tidak boleh melebihi ukuran kolom database.
function terlalu_panjang(array $isian) {
    foreach ($isian as [$teks, $maks]) if (mb_strlen($teks) > $maks) return true;
    return false;
}
// "Rp 150.000,00" menjadi 150000. Format lain (termasuk minus atau sen) menjadi 0, lalu ditolak.
function angka_rupiah($s) { return is_string($s) && preg_match('/\A(?:Rp ?)?([\d.]+)(?:,00)?\z/', trim($s), $m) ? (int)str_replace('.', '', $m[1]) : 0; }
// Kode data dari nomor urut, misalnya PLG001.
function kode($awalan, $id) { return $awalan . str_pad($id, 3, '0', STR_PAD_LEFT); }
const STATUS_LIST = ['Diterima', 'Diproses', 'Selesai', 'Diambil', 'Diantar'];
