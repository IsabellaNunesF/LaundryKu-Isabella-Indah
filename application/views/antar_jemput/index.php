<h2>Jadwal Antar Jemput</h2>
<p class="kecil">Antar jemput dicatat dari halaman detail order.</p>
<table class="js-data-table"><tr><th>Kode</th><th>Jadwal</th><th>No. Order</th><th>Pelanggan</th><th>Alamat</th><th>Karyawan</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= kode('KJA', $r['id_aj']) ?></td><td><?= date('d-m-Y H:i', strtotime($r['jadwal'])) ?></td><td><a href="<?= site_url('order/detail') ?>/<?= h($r['no_order']) ?>"><?= h($r['no_order']) ?></a></td><td><?= h($r['pelanggan']) ?></td><td><?= h($r['alamat']) ?></td><td><?= h($r['petugas']) ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6">Belum ada data.</td></tr><?php endif; ?></table>
