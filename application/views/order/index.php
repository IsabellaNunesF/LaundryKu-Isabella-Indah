<h2>Daftar Order dan Status Cucian</h2>
<form method="get" class="card noprint"><div class="row">
<div><label>No. order / nama</label><input name="q" style="width:100%" value="<?= h($q) ?>"></div>
<div><label>Status</label><select name="status" style="width:100%"><option value="">Semua</option><?php foreach (STATUS_LIST as $x): ?><option <?= $st === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?></select></div>
<div><label>Dari tanggal</label><input type="date" name="dari" value="<?= h($dari) ?>"></div>
<div><label>Sampai tanggal</label><input type="date" name="sampai" value="<?= h($sampai) ?>"></div></div>
<p><button class="btn">Cari</button> <a class="btn abu" href="<?= site_url('order') ?>">Reset</a></p></form>
<?php if (count($rows) === 200): ?><p class="kecil">Hanya 200 order terbaru yang ditampilkan. Order lebih lama: cari lewat form di atas.</p><?php endif; ?>
<table class="js-data-table kartu-hp daftar-order"><tr class="kepala"><th>No. Order</th><th>Pelanggan</th><th>Terima</th><th>Estimasi</th><th>Total</th><th>Bayar</th><th>Status</th><th>Order</th></tr>
<?php foreach ($rows as $r): $bay = status_bayar($r['total'], $r['dibayar']); ?>
<tr><td><a href="<?= site_url('order/detail') ?>/<?= h($r['no_order']) ?>"><?= h($r['no_order']) ?></a></td><td><?= h($r['nama']) ?></td><td><?= tgl($r['tgl_terima']) ?></td><td><?= tgl($r['tgl_estimasi']) ?></td>
<td><?= rupiah($r['total']) ?></td><td><?= $bay ?></td>
<?php if (in_array($r['status'], ['Diambil', 'Diantar'], true)): ?><td><?= h($r['status']) ?></td><?php else: ?>
<td><form method="post" action="<?= site_url('order/status') ?>"><?= csrf_field() ?><input type="hidden" name="no" value="<?= h($r['no_order']) ?>">
<select name="status" onchange="this.form.submit()"><?php foreach (STATUS_LIST as $x): ?><option <?= $r['status'] === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?></select></form></td><?php endif; ?>
<td><?= in_array($r['status'], ['Diambil', 'Diantar'], true) && $r['dibayar'] >= $r['total'] ? '<span class="badge bg-green">Selesai</span>' : 'Belum selesai' ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="8">Tidak ada order.</td></tr><?php endif; ?></table>
