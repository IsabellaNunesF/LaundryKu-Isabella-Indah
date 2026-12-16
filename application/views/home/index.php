<h2>Beranda</h2>
<div class="row">
<?php foreach ([['Diterima', (int)($per['Diterima'] ?? 0), 'bg-aqua', 'inbox'], ['Diproses', (int)($per['Diproses'] ?? 0), 'bg-yellow', 'refresh'],
    ['Selesai', (int)($per['Selesai'] ?? 0), 'bg-green', 'check'], ['Order hari ini', (int)$hariIni, 'bg-purple', 'calendar']] as [$label, $jumlah, $warna, $ikon]): ?>
<div class="small-box <?= $warna ?>"><div class="inner"><h3><?= $jumlah ?></h3><p><?= $label ?></p></div><div class="icon"><i class="fa fa-<?= $ikon ?>"></i></div></div>
<?php endforeach; ?>
</div>
<a class="btn" href="<?= site_url('order/tambah') ?>">+ Order Baru</a>
<h3>Cucian yang sedang dikerjakan (paling dekat estimasi)</h3>
<table class="rapat"><tr><th>No. Order</th><th>Pelanggan</th><th>Estimasi</th><th>Status</th></tr>
<?php foreach ($proses as $r): ?><tr><td><a href="<?= site_url('order/detail') ?>/<?= h($r['no_order']) ?>"><?= h($r['no_order']) ?></a></td><td><?= h($r['nama']) ?></td><td><?= tgl($r['tgl_estimasi']) ?></td><td><?= h($r['status']) ?></td></tr>
<?php endforeach; if (!$proses): ?><tr><td colspan="4">Belum ada.</td></tr><?php endif; ?></table>
