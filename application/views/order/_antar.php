<?php // Dipakai di Order Baru dan detail order. Isian mati selama belum dicentang, jadi tidak ikut terkirim. $lama = isian sebelumnya.
$lama = $lama ?? []; $pakai = !empty($lama['pakai_antar']); ?>
<label class="centang"><input type="checkbox" name="pakai_antar" value="1" <?= $pakai ? 'checked' : '' ?> onchange="const f = this.closest('form').querySelector('.isian-antar'); f.disabled = f.hidden = !this.checked"> Pakai antar jemput (gratis)</label>
<fieldset class="isian-antar" <?= $pakai ? '' : 'disabled hidden' ?>>
<?php if ($estimasi): /* di Order Baru sudah tampil di atas centang */ ?><p>Estimasi selesai: <b><?= h($estimasi) ?></b></p><?php endif; ?>
<div class="row"><div><label>Alamat</label><input name="alamat" style="width:100%" maxlength="255" required value="<?= h($lama['alamat'] ?? $alamat) ?>"></div>
<div><label>Tanggal jemput</label><input type="datetime-local" name="jadwal_jemput" value="<?= h($lama['jadwal_jemput'] ?? '') ?>"></div>
<div><label>Tanggal antar</label><input type="datetime-local" name="jadwal_antar" value="<?= h($lama['jadwal_antar'] ?? '') ?>"></div>
<div><label>Karyawan bertugas</label><select name="id_pengguna"><?php foreach ($staf as $x): ?><option value="<?= h($x['id_pengguna']) ?>" <?= $x['id_pengguna'] === ($lama['id_pengguna'] ?? user()['id']) ? 'selected' : '' ?>><?= h($x['nama']) ?></option><?php endforeach; ?></select></div></div>
<p class="kecil">Isi salah satu tanggal atau keduanya.</p>
</fieldset>
