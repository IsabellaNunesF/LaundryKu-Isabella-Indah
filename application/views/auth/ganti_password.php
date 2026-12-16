<h2>Ganti Password</h2>
<?php if ($wajib): ?><p>Password Anda masih password bawaan. Ganti dulu sebelum memakai aplikasi.</p><?php endif; ?>
<?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card" style="max-width:360px"><?= csrf_field() ?>
<label>Password baru (minimal 8 karakter)</label><input type="password" name="password" style="width:100%" minlength="8" required>
<label>Ulangi password baru</label><input type="password" name="ulang" style="width:100%" minlength="8" required>
<p><button class="btn">Simpan</button></p></form>
