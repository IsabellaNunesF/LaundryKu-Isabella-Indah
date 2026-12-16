<h2>Order Baru</h2>
<?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card"><?= csrf_field() ?>
<label>Pelanggan</label>
<select name="id_pelanggan" required><option value="">- pilih pelanggan -</option>
<?php foreach ($pel as $p): ?><option value="<?= (int)$p['id_pelanggan'] ?>" <?= (int)($_POST['id_pelanggan'] ?? 0) === (int)$p['id_pelanggan'] ? 'selected' : '' ?>><?= h($p['nama']) ?> (<?= h($p['no_hp'] ?: 'tanpa nomor') ?>)</option><?php endforeach; ?></select>
<a href="<?= site_url('pelanggan') ?>?kembali=1">+ pelanggan baru</a>
<h3>Layanan</h3>
<table id="tb"><tr><th>Layanan</th><th>Jumlah (Kg / satuan)</th><th>Harga satuan</th><th>Subtotal</th><th>Keterangan</th></tr></table>
<p><button type="button" class="btn abu" onclick="tambah()">+ Tambah baris layanan</button></p>
<p><b>Total: <span id="total">Rp0</span></b></p>
<p class="kecil">Nomor order, estimasi selesai, dan token tracking dibuat otomatis saat disimpan.</p>
<button class="btn">Simpan order</button></form>
<script>
const L = <?= json_encode($layanan, JSON_UNESCAPED_UNICODE) ?>;
const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
function tambah() {
  const tr = document.createElement('tr');
  let opt = '<option value="">- pilih -</option>';
  L.forEach(l => opt += `<option value="${l.id_layanan}">${l.nama_layanan} - ${l.paket_ukuran}</option>`);
  tr.innerHTML = `<td><select name="id_layanan[]" onchange="pilih(this)">${opt}</select></td>
   <td><input name="jumlah[]" type="number" step="0.1" min="0" style="width:90px" oninput="hitung()"></td>
   <td><input name="harga[]" type="number" style="width:100px" readonly oninput="hitung()"><div class="kecil"></div></td>
   <td class="sub">Rp0</td><td><input name="ket[]" style="width:130px"></td>`;
  document.getElementById('tb').appendChild(tr);
}
function pilih(sel) {
  const tr = sel.closest('tr'), l = L.find(x => x.id_layanan == sel.value), h = tr.querySelector('[name="harga[]"]');
  if (!l) { h.value = ''; } else {
    h.value = l.harga_min; h.readOnly = (l.harga_min == l.harga_max);
    tr.querySelector('.kecil').textContent = h.readOnly ? '' : `Rp${(+l.harga_min).toLocaleString('id-ID')} sampai Rp${(+l.harga_max).toLocaleString('id-ID')}`;
    h.min = l.harga_min; h.max = l.harga_max;
  }
  hitung();
}
function hitung() {
  let t = 0;
  document.querySelectorAll('#tb tr').forEach((tr, i) => { if (!i) return;
    const s = (parseFloat(tr.querySelector('[name="jumlah[]"]').value) || 0) * (parseFloat(tr.querySelector('[name="harga[]"]').value) || 0);
    tr.querySelector('.sub').textContent = rp(s); t += Math.round(s); });
  document.getElementById('total').textContent = rp(t);
}
tambah();
</script>
