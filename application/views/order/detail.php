<h2>Order <?= h($no) ?> <span class="badge"><?= h($o['status']) ?></span> <?php $sb = status_bayar($o['total'], $dibayar); ?><span class="badge <?= ['LUNAS' => 'bg-green', 'DP' => 'bg-yellow'][$sb] ?? 'bg-red' ?>"><?= $sb ?></span></h2>
<div class="row">
<div class="card"><b>Pelanggan</b> <?= h($o['id_pelanggan']) ?><br><?= h($o['nama']) ?><br><?= h($o['no_hp'] ?: 'tanpa nomor WhatsApp') ?><br><span class="kecil"><?= h($o['alamat_pel']) ?></span></div>
<div class="card"><b>Waktu</b><br>Terima: <?= tgl($o['tgl_terima']) ?><br>Estimasi selesai: <?= tgl($o['tgl_estimasi']) ?><br><span class="kecil">Dicatat oleh <?= h($o['petugas']) ?></span></div>
<?php if (!in_array($o['status'], ['Diambil', 'Diantar'], true)): ?>
<div class="card noprint"><b>Ubah status</b>
<form method="post" action="<?= site_url('order/status') ?>"><?= csrf_field() ?><input type="hidden" name="no" value="<?= h($no) ?>"><input type="hidden" name="kembali" value="order/detail">
<select name="status"><?php foreach (STATUS_LIST as $x): ?><option <?= $o['status'] === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?></select> <button class="btn">Simpan</button></form></div>
<?php endif; ?>
</div>

<table class="kartu-hp"><tr class="kepala"><th>Layanan</th><th>Jumlah</th><th>Harga satuan</th><th>Subtotal</th><th>Keterangan</th></tr>
<?php foreach ($det as $d): ?><tr><td><?= h($d['nama_layanan']) ?> (<?= h($d['paket_ukuran']) ?>)</td><td><?= (float)$d['jumlah'] ?><?= $d['kategori'] === 'Kiloan' ? ' Kg' : '' ?></td><td><?= rupiah($d['harga_satuan']) ?></td><td><?= rupiah($d['subtotal']) ?></td><td><?= h($d['keterangan']) ?></td></tr><?php endforeach; ?>
<tr class="jumlah"><th colspan="3" class="kanan">Total</th><th colspan="2"><?= rupiah($o['total']) ?></th></tr>
<tr class="jumlah"><td colspan="3" class="kanan">Sudah dibayar</td><td colspan="2"><?= rupiah($dibayar) ?></td></tr>
<tr class="jumlah"><td colspan="3" class="kanan">Sisa</td><td colspan="2"><?= rupiah($sisa) ?></td></tr></table>

<h3>Pembayaran</h3>
<table class="kartu-hp"><tr class="kepala"><th>Kode</th><th>Tanggal</th><th>Metode</th><th>Nominal</th><th>Bukti</th><th>Dicatat oleh</th><?php $pemilik = user()['peran'] === 'Pemilik'; if ($pemilik): ?><th class="noprint">Koreksi</th><?php endif; ?></tr>
<?php foreach ($bay as $b): ?><tr><td><?= h($b['id_bayar']) ?></td><td><?= tgl($b['tgl_bayar']) ?></td><td><?= h($b['metode']) ?></td><td><?= rupiah($b['nominal']) ?></td>
<td><?= $b['bukti_transfer'] ? '<a target="_blank" href="' . site_url('bukti/') . h($b['bukti_transfer']) . '">Lihat foto</a>' : '-' ?></td><td><?= h($b['petugas']) ?></td><?php if ($pemilik): ?>
<td class="noprint"><form method="post" onsubmit="return confirm('Batalkan pembayaran ini? Catatan dan foto buktinya dihapus permanen.')"><?= csrf_field() ?><input type="hidden" name="aksi" value="batal_bayar"><input type="hidden" name="id_bayar" value="<?= h($b['id_bayar']) ?>"><button class="btn btn-danger" style="background:#dd4b39">Batalkan pembayaran</button></form></td><?php endif; ?></tr>
<?php endforeach; if (!$bay): ?><tr><td colspan="7">Belum ada pembayaran.</td></tr><?php endif; ?></table>
<?php if ($sisa > 0): ?>
<form method="post" enctype="multipart/form-data" class="card noprint"><?= csrf_field() ?><input type="hidden" name="aksi" value="bayar"><input type="hidden" name="no" value="<?= h($no) ?>">
<div class="row"><div><label>Tanggal</label><input type="date" name="tgl_bayar" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" <?= user()['peran'] === 'Pemilik' ? '' : 'readonly' ?>></div>
<div><label>Metode</label><select name="metode"><option>Cash</option><option>Transfer</option></select></div>
<div><label>Nominal</label><input type="text" name="nominal" id="nominal" inputmode="numeric" autocomplete="off" value="Rp <?= number_format((float)$sisa, 2, ',', '.') ?>" required></div>
<div><label>Foto bukti (jika transfer)</label><input type="file" name="bukti" accept="image/jpeg,image/png"></div></div>
<p><button class="btn">Catat pembayaran</button></p></form><?php endif; ?>

<h3>Nota</h3>
<details class="card nota"><summary><b>Lihat nota</b></summary><pre style="white-space:pre-wrap;margin-top:10px"><?= preg_replace('/\*([^*\n]+)\*/', '<b>$1</b>', h($pesanNota)) ?></pre></details>

<h3>Kirim lewat WhatsApp</h3>
<div class="card noprint">
<?php if ($punyaHp): ?>
<a class="btn wa" target="_blank" href="<?= h(wa_link($o['no_hp'], $pesanNota)) ?>">Kirim nota dan link tracking</a>
<?php if ($o['status'] === 'Selesai'): ?><a class="btn wa" target="_blank" href="<?= h(wa_link($o['no_hp'], $pesanSelesai)) ?>">Kirim info cucian selesai</a><?php endif; ?>
<?php else: ?><div class="err">Pelanggan belum punya nomor WhatsApp. Gunakan nota manual, atau isi nomor di <a href="<?= site_url('pelanggan') ?>?edit=<?= h($o['id_pelanggan']) ?>">data pelanggan</a>.</div><?php endif; ?>
<?php if (preg_match('~//(localhost|127\.0\.0\.1|[^/:]+\.test)([:/]|$)~i', $link)): ?><div class="err">Link tracking hanya bisa dibuka di laptop ini. Isi $BASE_URL_TRACK di application/config/database.php sebelum mengirim.</div><?php endif; ?>
<p class="kecil">Link tracking: <a href="<?= h($link) ?>" target="_blank"><?= h($link) ?></a></p></div>

<h3>Antar jemput (gratis)</h3>
<table class="kartu-hp"><tr class="kepala"><th>Kode</th><th>Jadwal jemput</th><th>Jadwal antar</th><th>Alamat</th><th>Karyawan bertugas</th></tr>
<?php foreach ($aj as $a): ?><tr><td><?= h($a['id_aj']) ?></td><td><?= tgl_jam($a['jadwal_jemput']) ?></td><td><?= tgl_jam($a['jadwal_antar']) ?></td><td><?= h($a['alamat']) ?></td><td><?= h($a['petugas']) ?></td></tr>
<?php endforeach; if (!$aj): ?><tr><td colspan="5">Belum ada antar jemput.</td></tr><?php endif; ?></table>
<?php if (!$aj && !in_array($o['status'], ['Diambil', 'Diantar'], true)): ?>
<form method="post" class="card noprint"><?= csrf_field() ?><input type="hidden" name="aksi" value="antar"><input type="hidden" name="no" value="<?= h($no) ?>">
<?php $alamat = $o['alamat_pel']; $estimasi = tgl($o['tgl_estimasi']); require APPPATH . 'views/order/_antar.php'; ?>
<p><button class="btn">Catat antar jemput</button></p></form>
<?php endif; ?>

<?php if (user()['peran'] === 'Pemilik' && !$bay): ?><p class="noprint"><?= tombol_hapus('order/hapus', $no) ?> <span class="kecil">Hapus order ini (hanya bisa selama belum ada pembayaran).</span></p><?php endif; ?>
<script>
// Nominal tampil sebagai "Rp 150.000,00". Posisi kursor diingat dari jumlah angka di kanannya.
(() => {
  const el = document.getElementById('nominal');
  if (!el) return; // sudah lunas, tidak ada form bayar
  el.addEventListener('input', () => {
    const bulat = el.value.replace(/,\d*$/, '');
    let kanan = bulat.slice(el.selectionStart).replace(/\D/g, '').length;
    const angka = bulat.replace(/\D/g, '');
    el.value = angka ? 'Rp ' + Number(angka).toLocaleString('id-ID') + ',00' : '';
    if (!angka) return;
    let p = el.value.length - 3;
    while (kanan > 0 && p > 3) if (/\d/.test(el.value[--p])) kanan--;
    while (el.value[p - 1] === '.') p--; // tepat setelah angka, supaya Backspace tidak tersangkut di titik
    el.setSelectionRange(p, p);
  });
  // klik hanya digeser kalau jatuh di dalam "Rp " atau ",00"
  el.addEventListener('click', () => {
    if (el.selectionStart !== el.selectionEnd || !el.value) return;
    const p = Math.min(Math.max(el.selectionStart, 3), el.value.length - 3);
    el.setSelectionRange(p, p);
  });
})();
</script>
