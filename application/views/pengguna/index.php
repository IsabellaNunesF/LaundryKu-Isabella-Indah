<h2>Kelola Pengguna</h2>
<div class="card"><h3 style="margin-top:0">Tambah pengguna</h3><form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="tambah">
<div class="row"><div><label>Nama</label><input name="nama" style="width:100%" required></div><div><label>Username</label><input name="username" style="width:100%" required></div>
<div><label>Password</label><input type="password" name="password" style="width:100%" required></div>
<div><label>Peran</label><select name="peran" style="width:100%"><option>Karyawan</option><option>Pemilik</option></select></div></div>
<p><button class="btn">Tambah</button></p></form></div>
<table><tr><th>Kode</th><th>Nama</th><th>Username</th><th>Peran</th><th>Ganti password</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= kode('PGN', $r['id_pengguna']) ?></td><td><?= h($r['nama']) ?></td><td><?= h($r['username']) ?></td><td><?= h($r['peran']) ?></td>
<td><form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="password"><input type="hidden" name="id" value="<?= (int)$r['id_pengguna'] ?>">
<input type="password" name="password" placeholder="password baru" required> <button class="btn abu">Simpan</button></form></td><td><?= $r['id_pengguna'] == user()['id'] ? '' : tombol_hapus('pengguna/hapus', $r['id_pengguna']) ?></td></tr><?php endforeach; ?></table>
