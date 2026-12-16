<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil Pengembang | LaundryKu</title>
<style>
body{margin:0;background:#E6ECF6;color:#222;font-family:Arial,sans-serif}
main{max-width:420px;margin:0 auto;padding:24px 14px;text-align:center}
h1{color:#4A6FA5;margin:0 0 4px}
.kartu{background:#fff;border-top:4px solid #4A6FA5;border-radius:12px;padding:20px;margin:16px 0;box-shadow:0 4px 14px rgba(0,0,0,.08)}
.kartu img{width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #4A6FA5}
h2{font-size:1.05rem;margin:10px 0 4px}p{margin:4px 0;line-height:1.5}
</style></head><body><main>
<h1>LaundryKu</h1><p>Sistem informasi pengelolaan laundry berbasis web untuk Laundry Salma</p>
<?php foreach ($pengembang as $p): ?>
<div class="kartu">
<?php if (is_file(FCPATH . $p['foto'])): ?><img src="<?= h(base_url($p['foto'])) ?>" alt="Foto <?= h($p['nama']) ?>"><?php endif; ?>
<h2><?= h($p['nama']) ?></h2><p>NIM <?= h($p['nim']) ?></p>
</div>
<?php endforeach; ?>
<p>ISB Atma Luhur Pangkalpinang, mata kuliah Metodologi dan Pengembangan Sistem Informasi</p>
</main></body></html>
