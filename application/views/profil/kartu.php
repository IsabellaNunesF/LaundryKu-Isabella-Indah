<div class="tim">
<?php foreach ($pengembang as $p): ?>
<div class="kartu">
<?php if (is_file(FCPATH . $p['foto'])): ?><img src="<?= h(base_url($p['foto'])) ?>" alt="Foto <?= h($p['nama']) ?>"><?php else: ?><div class="tanpa-foto">Belum ada foto</div><?php endif; ?>
<h2><?= h($p['nama']) ?></h2><p>NIM <?= h($p['nim']) ?></p>
</div>
<?php endforeach; ?>
</div>
<p>ISB Atma Luhur Pangkalpinang, mata kuliah Metodologi dan Pengembangan Sistem Informasi</p>
