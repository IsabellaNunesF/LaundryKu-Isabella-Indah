<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Status Cucian | Laundry Salma</title><link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
<style>.st{display:flex;gap:4px;margin:14px 0}.st div{flex:1;text-align:center;font-size:12px;padding:8px 2px;border:1px solid #aab4c6;background:#fff;border-radius:4px}.st .on{background:#4A6FA5;color:#fff;font-weight:bold;border-color:#4A6FA5}.st .lalu{background:#dfe7f3}</style></head><body>
<main style="max-width:420px"><div class="card"><b style="font-size:18px">Laundry Salma</b><div class="kecil">Status cucian Anda</div>
<?php if (!$o): ?><p>Link tidak ditemukan. Periksa kembali link yang dikirim lewat WhatsApp.</p>
<?php else: ?>
<p>No. Order: <b><?= h($o['no_order']) ?></b><br>Pelanggan: <?= h($o['nama']) ?><br>Tanggal terima: <?= date('d-m-Y', strtotime($o['tgl_terima'])) ?><br>Estimasi selesai: <b><?= date('d-m-Y', strtotime($o['tgl_estimasi'])) ?></b></p>
<div class="st"><?php foreach ($tahap as $i => $x): ?><div class="<?= $i === $idx ? 'on' : ($i < $idx ? 'lalu' : '') ?>"><?= h($x) ?></div><?php endforeach; ?></div>
<?php if ($idx === 2): ?><p><b>Cucian sudah selesai.</b> Silakan diambil, atau tunggu pengantaran.</p><?php endif; ?>
<table><tr><th>Layanan</th><th>Jumlah</th></tr>
<?php foreach ($det as $d): ?><tr><td><?= h($d['nama_layanan']) ?> (<?= h($d['paket_ukuran']) ?>)</td><td><?= (float)$d['jumlah'] ?><?= $d['kategori'] === 'Kiloan' ? ' Kg' : '' ?></td></tr><?php endforeach; ?></table>
<p class="kecil">Tanggal estimasi untuk bed cover, sprei, dan sepatu berupa perkiraan (4 sampai 5 hari).</p>
<?php endif; ?></div></main></body></html>
