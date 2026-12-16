<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | LaundryKu</title>
<link rel="stylesheet" href="<?= base_url('assets/zay/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/zay/css/templatemo.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/publik.css') ?>"></head><body>
<nav class="navbar bg-white shadow-sm"><div class="container justify-content-center"><span class="navbar-brand logo h1 m-0 text-success"><img src="<?= base_url('assets/img/logo-head.png') ?>" alt="LaundryKu" height="34"></span></div></nav>
<main><div class="kartu">
<h1 class="text-center">Selamat datang</h1>
<p class="text-center text-muted">Masuk untuk mengelola order Laundry Salma</p>
<?php if ($err): ?><div class="alert alert-danger"><?= h($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label class="form-label" for="username">Username</label><input id="username" name="username" class="form-control mb-3" required autofocus>
<label class="form-label" for="password">Password</label><input id="password" type="password" name="password" class="form-control mb-4" required>
<button class="btn btn-success text-white">Masuk</button></form>
</div></main>
<footer class="bg-dark text-light text-center py-3 small">Laundry Salma &middot; Desain oleh <a class="text-light" href="https://templatemo.com" target="_blank" rel="noopener">TemplateMo</a></footer>
</body></html>
