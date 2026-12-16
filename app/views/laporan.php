<h2>Laporan Transaksi <?= $jenis ?>: <?= h($label) ?></h2>
<form method="get" class="card noprint"><input type="hidden" name="r" value="laporan"><div class="row">
<div><label>Jenis</label><select name="jenis" onchange="this.form.submit()"><option value="harian" <?= $jenis === 'harian' ? 'selected' : '' ?>>Harian</option><option value="bulanan" <?= $jenis === 'bulanan' ? 'selected' : '' ?>>Bulanan</option></select></div>
<div><label><?= $jenis === 'harian' ? 'Tanggal' : 'Bulan' ?></label>
<?php if ($jenis === 'harian'): ?><input type="date" name="tanggal" value="<?= h($tg) ?>"><?php else: ?><input type="month" name="bulan" value="<?= h($bln) ?>"><?php endif; ?></div></div>
<p><button class="btn">Tampilkan</button> <button type="button" class="btn abu" onclick="print()">Cetak</button></p></form>
<div class="row">
<div class="card"><div class="kecil">Pemasukan</div><b style="font-size:22px"><?= rupiah($cash + $tf) ?></b></div>
<div class="card"><div class="kecil">Cash</div><b style="font-size:22px"><?= rupiah($cash) ?></b></div>
<div class="card"><div class="kecil">Transfer</div><b style="font-size:22px"><?= rupiah($tf) ?></b></div>
<div class="card"><div class="kecil">Order masuk</div><b style="font-size:22px"><?= (int)$jmlOrder ?></b><div class="kecil">nilai <?= rupiah($nilaiOrder) ?>, kiloan <?= $totKg ?> Kg</div></div></div>
<table><tr><th>Tanggal</th><th>No. Order</th><th>Pelanggan</th><th>Metode</th><th>Nominal</th><th>Dicatat oleh</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= tgl($r['tgl_bayar']) ?></td><td><a href="index.php?r=order/detail&amp;no=<?= h($r['no_order']) ?>"><?= h($r['no_order']) ?></a></td><td><?= h($r['nama']) ?></td><td><?= h($r['metode']) ?></td><td><?= rupiah($r['nominal']) ?></td><td><?= h($r['petugas']) ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6">Tidak ada pembayaran pada periode ini.</td></tr><?php endif; ?></table>
