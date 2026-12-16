<h2>Order Baru</h2>
<?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card" onsubmit="this.querySelector('#simpan').disabled = true"><?= csrf_field() ?>
<label>Pelanggan</label>
<select name="id_pelanggan" required onchange="this.form.alamat.value = this.selectedOptions[0].dataset.alamat || ''"><option value="">- pilih pelanggan -</option>
<?php foreach ($pel as $p): ?><option value="<?= h($p['id_pelanggan']) ?>" data-alamat="<?= h($p['alamat']) ?>" <?= ($_POST['id_pelanggan'] ?? '') === $p['id_pelanggan'] ? 'selected' : '' ?>><?= h($p['nama']) ?> (<?= h($p['no_hp'] ?: 'tanpa nomor') ?>)</option><?php endforeach; ?></select>
<a class="tautan" href="<?= site_url('pelanggan') ?>?kembali=1">+ pelanggan baru</a>
<h3>Layanan</h3>
<table id="tb" class="kartu-hp"><tr class="kepala"><th>Layanan</th><th>Jumlah (Kg / satuan)</th><th>Harga satuan</th><th>Subtotal</th><th>Keterangan</th></tr></table>
<p><button type="button" class="btn abu" onclick="tambah()">+ Tambah baris layanan</button></p>
<p><b>Total: <span id="total">Rp0</span></b><br>Estimasi selesai: <b id="estimasi">-</b></p>
<?php $lama = $_POST; $alamat = ''; $estimasi = null; require APPPATH . 'views/order/_antar.php'; ?>
<p class="kecil">Nomor order dan token tracking dibuat otomatis saat disimpan.</p>
<button class="btn" id="simpan">Simpan order</button></form>
<script>
const L = <?= json_encode($layanan, JSON_UNESCAPED_UNICODE) ?>;
const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
function tambah() {
  const tr = document.createElement('tr');
  let opt = '<option value="">- pilih -</option>';
  L.forEach(l => opt += `<option value="${l.id_layanan}">${l.nama_layanan} - ${l.paket_ukuran}</option>`);
  tr.innerHTML = `<td data-label="Layanan"><select name="id_layanan[]" onchange="pilih(this)">${opt}</select></td>
   <td data-label="Jumlah (Kg / satuan)"><input name="jumlah[]" type="number" step="0.01" min="0" oninput="hitung()"></td>
   <td data-label="Harga satuan"><input name="harga[]" type="number" readonly></td>
   <td class="sub" data-label="Subtotal">Rp0</td><td data-label="Keterangan"><input name="ket[]"></td>`;
  document.getElementById('tb').appendChild(tr);
}
function pilih(sel) {
  const tr = sel.closest('tr'), l = L.find(x => x.id_layanan == sel.value), h = tr.querySelector('[name="harga[]"]');
  h.value = l ? l.harga_min : '';
  hitung();
}
let urutan = 0;
async function hitung() {
  const ini = ++urutan;
  const r = await fetch(<?= json_encode(site_url('order/hitung')) ?>, {method: 'POST', body: new FormData(document.getElementById('tb').closest('form'))});
  if (!r.ok || ini !== urutan) return; // abaikan jawaban lama
  const d = await r.json();
  document.querySelectorAll('#tb .sub').forEach((td, i) => td.textContent = rp(d.subtotal[i] || 0));
  document.getElementById('total').textContent = rp(d.total);
  document.getElementById('estimasi').textContent = d.tanggalEstimasi;
}
tambah();
// hidupkan lagi kalau halaman dibuka lewat tombol Kembali
window.addEventListener('pageshow', () => document.getElementById('simpan').disabled = false);
</script>
