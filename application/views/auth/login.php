<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | LaundryKu</title><link rel="stylesheet" href="<?= base_url('assets/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/adminlte/bower_components/font-awesome/css/font-awesome.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/AdminLTE.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/skins/skin-blue.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/app.css') ?>"></head><body class="hold-transition login-page">
<div class="login-box"><div class="login-logo"><b>Laundry</b>Ku</div><div class="login-box-body content">
<p class="login-box-msg">Laundry Salma</p>
<?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><label>Username</label><input name="username" style="width:100%" required autofocus>
<label>Password</label><input type="password" name="password" style="width:100%" required>
<p><button class="btn" style="width:100%">Masuk</button></p></form>
</div></div></body></html>
