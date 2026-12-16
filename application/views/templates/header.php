<?php
// Dipanggil oleh view() di system/core/Controller.php. Controller harus sudah memanggil require_login().
$u = user();
?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul ?? 'LaundryKu') ?> | LaundryKu</title>
<link rel="stylesheet" href="<?= base_url('assets/style.css') ?>"></head><body>
<header class="top"><b>LaundryKu</b><span>Laundry Salma</span><span class="sp"></span>
<span><?= h($u['nama']) ?> (<?= h($u['peran']) ?>) <a href="<?= site_url('auth/ganti-password') ?>">Ganti password</a> | <form method="post" action="<?= site_url('auth/logout') ?>" style="display:inline"><?= csrf_field() ?><button class="btn abu">Keluar</button></form></span></header>
<nav class="nav">
<a href="<?= site_url() ?>">Beranda</a><a href="<?= site_url('order/tambah') ?>">Order Baru</a><a href="<?= site_url('order') ?>">Daftar Order</a>
<a href="<?= site_url('pelanggan') ?>">Pelanggan</a><a href="<?= site_url('antar-jemput') ?>">Antar Jemput</a>
<?php if ($u['peran'] === 'Pemilik'): ?><a href="<?= site_url('layanan') ?>">Layanan dan Tarif</a><a href="<?= site_url('laporan') ?>">Laporan</a><a href="<?= site_url('pengguna') ?>">Pengguna</a><?php endif; ?>
</nav><main>
<?php if ($f = flash()): ?><div class="<?= h($f['tipe']) ?>"><?= h($f['pesan']) ?></div><?php endif; ?>
