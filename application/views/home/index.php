<h2>Beranda</h2>
<div class="row">
<?php foreach (['Diterima','Diproses','Selesai'] as $st): ?>
<div class="card"><div class="kecil"><?= $st ?></div><b style="font-size:26px"><?= (int)($per[$st] ?? 0) ?></b></div>
<?php endforeach; ?>
<div class="card"><div class="kecil">Order hari ini</div><b style="font-size:26px"><?= (int)$hariIni ?></b></div>
</div>
<a class="btn" href="<?= site_url('order/tambah') ?>">+ Order Baru</a>
<h3>Cucian yang sedang dikerjakan (paling dekat estimasi)</h3>
<table><tr><th>No. Order</th><th>Pelanggan</th><th>Estimasi</th><th>Status</th></tr>
<?php foreach ($proses as $r): ?><tr><td><a href="<?= site_url('order/detail') ?>/<?= h($r['no_order']) ?>"><?= h($r['no_order']) ?></a></td><td><?= h($r['nama']) ?></td><td><?= tgl($r['tgl_estimasi']) ?></td><td><?= h($r['status']) ?></td></tr>
<?php endforeach; if (!$proses): ?><tr><td colspan="4">Belum ada.</td></tr><?php endif; ?></table>
