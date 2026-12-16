<h2>Layanan dan Tarif</h2>
<div class="card"><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= h($edit['id_layanan'] ?? '') ?>">
<div class="row">
<div><label>Kategori</label><input name="kategori" list="kat" style="width:100%" required value="<?= h($edit['kategori'] ?? '') ?>"><datalist id="kat"><option>Kiloan<option>Bed Cover<option>Sprei<option>Sepatu</datalist></div>
<div><label>Nama layanan</label><input name="nama_layanan" style="width:100%" required value="<?= h($edit['nama_layanan'] ?? '') ?>"></div>
<div><label>Paket atau ukuran</label><input name="paket_ukuran" style="width:100%" required value="<?= h($edit['paket_ukuran'] ?? '') ?>"></div></div>
<div class="row">
<div><label>Harga (Rp)</label><input type="number" name="harga_min" style="width:100%" required value="<?= h($edit['harga_min'] ?? '') ?>"></div>
<div><label>Harga maksimal (kosongkan jika harga tetap)</label><input type="number" name="harga_max" style="width:100%" value="<?= $edit && $edit['harga_max'] != $edit['harga_min'] ? h($edit['harga_max']) : '' ?>"></div>
<div><label>Lama pengerjaan (hari)</label><input type="number" name="lama_pengerjaan" style="width:100%" required value="<?= h($edit['lama_pengerjaan'] ?? '') ?>"></div></div>
<p><button class="btn"><?= $edit ? 'Simpan perubahan' : 'Tambah layanan' ?></button><?php if ($edit): ?> <a class="btn abu" href="<?= site_url('layanan') ?>">Batal</a><?php endif; ?></p></form></div>
<table class="js-data-table"><tr><th>Kode</th><th>Kategori</th><th>Layanan</th><th>Paket / ukuran</th><th>Harga</th><th>Lama</th><th class="kanan">Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= h($r['id_layanan']) ?></td><td><?= h($r['kategori']) ?></td><td><?= h($r['nama_layanan']) ?></td><td><?= h($r['paket_ukuran']) ?></td>
<td><?= rupiah($r['harga_min']) ?><?= $r['harga_max'] != $r['harga_min'] ? ' sampai ' . rupiah($r['harga_max']) : '' ?><?= $r['kategori']==='Kiloan' ? ' /kg' : '' ?></td>
<td><?= (int)$r['lama_pengerjaan'] ?> hari</td><td class="aksi"><a class="btn abu" href="<?= site_url('layanan') ?>?edit=<?= h($r['id_layanan']) ?>">Ubah</a> <?= tombol_hapus('layanan/hapus', $r['id_layanan']) ?></td></tr><?php endforeach; ?></table>
