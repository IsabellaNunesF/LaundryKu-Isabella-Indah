<h2>Daftar Order dan Status Cucian</h2>
<form method="get" class="card noprint"><input type="hidden" name="r" value="order/daftar"><div class="row">
<div><label>No. order / nama</label><input name="q" style="width:100%" value="<?= h($q) ?>"></div>
<div><label>Status</label><select name="status" style="width:100%"><option value="">Semua</option><?php foreach (STATUS_LIST as $x): ?><option <?= $st === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?></select></div>
<div><label>Dari tanggal</label><input type="date" name="dari" value="<?= h($dari) ?>"></div>
<div><label>Sampai tanggal</label><input type="date" name="sampai" value="<?= h($sampai) ?>"></div></div>
<p><button class="btn">Cari</button> <a class="btn abu" href="index.php?r=order/daftar">Reset</a></p></form>
<table><tr><th>No. Order</th><th>Pelanggan</th><th>Terima</th><th>Estimasi</th><th>Total</th><th>Bayar</th><th>Status</th></tr>
<?php foreach ($rows as $r): $bay = $r['dibayar'] >= $r['total'] ? 'Lunas' : ($r['dibayar'] > 0 ? 'Sebagian' : 'Belum'); ?>
<tr><td><a href="index.php?r=order/detail&amp;no=<?= h($r['no_order']) ?>"><?= h($r['no_order']) ?></a></td><td><?= h($r['nama']) ?></td><td><?= tgl($r['tgl_terima']) ?></td><td><?= tgl($r['tgl_estimasi']) ?></td>
<td><?= rupiah($r['total']) ?></td><td><?= $bay ?></td>
<td><form method="post" action="index.php?r=order/status"><?= csrf_field() ?><input type="hidden" name="no" value="<?= h($r['no_order']) ?>">
<select name="status" onchange="this.form.submit()"><?php foreach (STATUS_LIST as $x): ?><option <?= $r['status'] === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?></select></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="7">Tidak ada order.</td></tr><?php endif; ?></table>
