<h2>Data Pelanggan</h2>
<div class="card"><form method="post"><?= csrf_field() ?>
<input type="hidden" name="id" value="<?= h($edit['id_pelanggan'] ?? '') ?>">
<?php if (!empty($_GET['kembali'])): ?><input type="hidden" name="kembali" value="1"><?php endif; ?>
<div class="row"><div><label>Nama</label><input name="nama" style="width:100%" required value="<?= h($edit['nama'] ?? '') ?>"></div>
<div><label>Nomor WhatsApp</label><input name="no_hp" style="width:100%" placeholder="08xxxxxxxxxx" value="<?= h($edit['no_hp'] ?? '') ?>"></div>
<div><label>Alamat</label><input name="alamat" style="width:100%" value="<?= h($edit['alamat'] ?? '') ?>"></div></div>
<p><button class="btn"><?= $edit ? 'Simpan perubahan' : 'Tambah pelanggan' ?></button>
<?php if ($edit): ?> <a class="btn abu" href="index.php?r=pelanggan">Batal</a><?php endif; ?></p></form></div>
<form method="get" class="noprint"><input type="hidden" name="r" value="pelanggan"><input name="q" placeholder="Cari nama atau nomor" value="<?= h($q) ?>"> <button class="btn">Cari</button></form><br>
<table><tr><th>Nama</th><th>No. WhatsApp</th><th>Alamat</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= h($r['nama']) ?></td><td><?= h($r['no_hp']) ?></td><td><?= h($r['alamat']) ?></td>
<td><a href="index.php?r=pelanggan&amp;edit=<?= (int)$r['id_pelanggan'] ?>">Ubah</a></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="4">Belum ada data.</td></tr><?php endif; ?></table>
