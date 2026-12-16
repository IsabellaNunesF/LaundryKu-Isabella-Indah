<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil Pengembang | LaundryKu</title>
<style>
body{margin:0;background:#f7fafc;color:#1c2b3a;font-family:"Segoe UI",system-ui,sans-serif}
main{max-width:560px;margin:0 auto;padding:24px 14px;text-align:center}
h1{color:#23507a;font-weight:600;margin:0 0 4px}
.kartu{background:#fff;border:1px solid #e2eaf1;border-radius:12px;padding:20px;margin:16px 0}
.kartu img{width:120px;height:120px;border-radius:50%;object-fit:cover}
h2{font-size:1.05rem;margin:10px 0 4px}p{margin:4px 0;line-height:1.5}
.tim{display:flex;gap:16px;justify-content:center;align-items:stretch;margin:16px 0}
.tim .kartu{flex:1;min-width:0;margin:0;padding:12px 12px 16px}
.tim img,.tim .tanpa-foto{display:block;width:100%;height:auto;aspect-ratio:3/4;object-fit:cover;border:0;border-radius:14px}
.tim .tanpa-foto{display:flex;align-items:center;justify-content:center;background:#e4f1fa;color:#5f6f7f}
.tim h2{font-size:15px;font-weight:600;margin:12px 0 4px}
</style></head><body><main>
<h1><img src="<?= h(base_url('assets/img/logo-head.png')) ?>" alt="LaundryKu" height="44"></h1><p>Sistem informasi pengelolaan laundry berbasis web untuk Laundry Salma</p>
<?php require APPPATH . 'views/profil/kartu.php'; ?>
</main></body></html>
