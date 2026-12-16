<?php
// Dipanggil oleh view() di app/core/helpers.php. Controller harus sudah memanggil require_login().
$u = user();
?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul ?? 'LaundryKu') ?> | LaundryKu</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<header class="top"><b>LaundryKu</b><span>Laundry Salma</span><span class="sp"></span>
<span><?= h($u['nama']) ?> (<?= h($u['peran']) ?>) <a href="index.php?r=ganti_password">Ganti password</a> | <a href="index.php?r=logout">Keluar</a></span></header>
<nav class="nav">
<a href="index.php">Beranda</a><a href="index.php?r=order/baru">Order Baru</a><a href="index.php?r=order/daftar">Daftar Order</a>
<a href="index.php?r=pelanggan">Pelanggan</a><a href="index.php?r=antar_jemput">Antar Jemput</a>
<?php if ($u['peran'] === 'Pemilik'): ?><a href="index.php?r=layanan">Layanan dan Tarif</a><a href="index.php?r=laporan">Laporan</a><a href="index.php?r=pengguna">Pengguna</a><?php endif; ?>
</nav><main>
<?php if ($f = flash()): ?><div class="ok"><?= h($f) ?></div><?php endif; ?>
