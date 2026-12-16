<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Status Cucian | Laundry Salma</title>
<link rel="stylesheet" href="<?= base_url('assets/zay/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/zay/css/templatemo.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/publik.css') ?>"></head><body>
<nav class="navbar bg-white shadow-sm"><div class="container justify-content-center"><span class="navbar-brand logo h1 m-0 text-success"><img src="<?= base_url('assets/img/logo-head.png') ?>" alt="LaundryKu" height="34"></span></div></nav>
<main><div class="kartu">
<h1>Status cucian Anda</h1>
<?php if (!$o): ?><p>Link tidak ditemukan. Periksa kembali link yang dikirim lewat WhatsApp.</p>
<?php else: ?>
<p>No. Order: <b><?= h($o['no_order']) ?></b><br>Pelanggan: <?= h($o['nama']) ?><br>Tanggal terima: <?= date('d-m-Y', strtotime($o['tgl_terima'])) ?><br>Estimasi selesai: <b><?= date('d-m-Y', strtotime($o['tgl_estimasi'])) ?></b></p>
<div class="tahap"><?php foreach ($tahap as $i => $x): ?><div class="<?= $i === $idx ? 'on' : ($i < $idx ? 'lalu' : '') ?>"><?= h($x) ?></div><?php endforeach; ?></div>
<?php if ($idx === 2): ?><p><b>Cucian sudah selesai.</b> Silakan diambil, atau tunggu pengantaran.</p><?php endif; ?>
<table class="table"><tr><th>Layanan</th><th>Jumlah</th></tr>
<?php foreach ($det as $d): ?><tr><td><?= h($d['nama_layanan']) ?> (<?= h($d['paket_ukuran']) ?>)</td><td><?= (float)$d['jumlah'] ?><?= $d['kategori'] === 'Kiloan' ? ' Kg' : '' ?></td></tr><?php endforeach; ?></table>
<p class="small text-muted mb-0">Tanggal estimasi untuk bed cover, sprei, dan sepatu berupa perkiraan (4 sampai 5 hari).</p>
<?php endif; ?></div></main>
<footer class="bg-dark text-light text-center py-3 small">Laundry Salma &middot; Desain oleh <a class="text-light" href="https://templatemo.com" target="_blank" rel="noopener">TemplateMo</a></footer>
</body></html>
