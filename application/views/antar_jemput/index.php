<h2>Jadwal Antar Jemput</h2>
<p class="kecil">Antar jemput dicatat saat membuat order atau dari halaman detail order.</p>
<table class="js-data-table"><tr><th>Kode</th><th>No. Order</th><th>Pelanggan</th><th>Jadwal jemput</th><th>Estimasi selesai</th><th>Jadwal antar</th><th>Alamat</th><th>Karyawan</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= h($r['id_aj']) ?></td><td><a href="<?= site_url('order/detail') ?>/<?= h($r['no_order']) ?>"><?= h($r['no_order']) ?></a></td><td><?= h($r['pelanggan']) ?></td><td><?= tgl_jam($r['jadwal_jemput']) ?></td><td><?= tgl($r['tgl_estimasi']) ?></td><td><?= tgl_jam($r['jadwal_antar']) ?></td><td><?= h($r['alamat']) ?></td><td><?= h($r['petugas']) ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="8">Belum ada data.</td></tr><?php endif; ?></table>
