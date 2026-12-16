<?php
// Dipanggil oleh view() di system/core/Controller.php. Controller harus sudah memanggil require_login().
$u = user();
$menu = [['', 'Beranda', 'dashboard'], ['order/tambah', 'Order Baru', 'plus-circle'], ['order', 'Daftar Order', 'list'],
    ['pelanggan', 'Pelanggan', 'users'], ['antar-jemput', 'Antar Jemput', 'truck']];
if ($u['peran'] === 'Pemilik') array_push($menu, ['layanan', 'Layanan dan Tarif', 'tags'], ['laporan', 'Laporan', 'bar-chart'], ['pengguna', 'Pengguna', 'user-secret']);
?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul ?? 'LaundryKu') ?> | LaundryKu</title>
<link rel="stylesheet" href="<?= base_url('assets/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/adminlte/bower_components/font-awesome/css/font-awesome.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/AdminLTE.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/skins/skin-blue.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/adminlte/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head><body class="hold-transition skin-blue sidebar-mini">
<script>(() => { const m = matchMedia('(min-width:768px) and (max-width:991px)'), atur = () => document.body.classList.toggle('sidebar-collapse', m.matches); atur(); m.addEventListener('change', atur); })(); // menu samping tertutup di layar sedang</script>
<div class="wrapper">
<header class="main-header">
<a href="<?= site_url() ?>" class="logo"><span class="logo-mini"><img src="<?= base_url('assets/img/logo-mark.png') ?>" alt="LaundryKu"></span><span class="logo-lg"><img src="<?= base_url('assets/img/logo-head.png') ?>" alt="LaundryKu"></span></a>
<nav class="navbar navbar-static-top">
<a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"><span class="sr-only">Buka menu</span></a>
<div class="navbar-custom-menu"><ul class="nav navbar-nav">
<li><a href="<?= site_url('auth/ganti-password') ?>" title="Ganti password"><i class="fa fa-user"></i> <span class="nama-user"><?= h($u['nama']) ?> (<?= h($u['peran']) ?>)</span></a></li>
<li><form method="post" action="<?= site_url('auth/logout') ?>" class="keluar"><?= csrf_field() ?><button class="btn"><i class="fa fa-sign-out"></i> Keluar</button></form></li>
</ul></div></nav></header>
<aside class="main-sidebar"><section class="sidebar"><ul class="sidebar-menu" data-widget="tree">
<li class="header">LAUNDRY SALMA</li>
<?php foreach ($menu as [$tautan, $teksMenu, $ikonMenu]): ?>
<li class="<?= ROUTE === $tautan ? 'active' : '' ?>"><a href="<?= site_url($tautan) ?>"><i class="fa fa-<?= $ikonMenu ?>"></i> <span><?= $teksMenu ?></span></a></li>
<?php endforeach; ?>
<li class="<?= ROUTE === 'pengembang' ? 'active' : '' ?>"><a href="<?= site_url('pengembang') ?>"><i class="fa fa-id-card"></i> <span>Profil Pengembang</span></a></li>
</ul></section></aside>
<div class="content-wrapper"><section class="content">
<?php if ($f = flash()): ?><div class="<?= h($f['tipe']) ?>"><?= h($f['pesan']) ?></div><?php endif; ?>
