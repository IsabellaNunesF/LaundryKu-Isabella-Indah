<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | LaundryKu</title><link rel="stylesheet" href="<?= base_url('assets/style.css') ?>"></head><body>
<main style="max-width:360px"><div class="card"><h2>LaundryKu</h2><div class="kecil">Laundry Salma</div>
<?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><label>Username</label><input name="username" style="width:100%" required autofocus>
<label>Password</label><input type="password" name="password" style="width:100%" required>
<p><button class="btn" style="width:100%">Masuk</button></p></form></div></main></body></html>
