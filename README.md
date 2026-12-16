# LaundryKu-Isabella-Indah
Pengembangan web sistem informasi LaundryKu (mata kuliah Metodologi Pengembangan Sistem Informasi).

Aplikasi pencatatan order laundry untuk Laundry Salma: pelanggan, layanan dan tarif, order, pembayaran, antar jemput, laporan, dan halaman tracking pelanggan.

## Cara menjalankan
Lihat [LANGKAH.md](LANGKAH.md). Ringkasnya: salin folder ke `C:\laragon\www\laundryku`, jalankan `database/laundryku.sql`, lalu buka `http://localhost/laundryku/`.

## Catatan pengembangan

### Tahap 1: MVC dan perbaikan keamanan dasar
- Kode dipisah menjadi model (`app/models`), view (`app/views`), dan controller (`app/controllers`) dengan satu pintu masuk `index.php`.
- Semua form POST memakai token CSRF.
- Nomor order dikunci dengan `GET_LOCK` agar tidak kembar, dan penyimpanan order di-rollback jika gagal.
- Detail error masuk ke log server, tidak ditampilkan di browser.
- Pengujian: halaman hasil MVC dibandingkan dengan versi lama, POST tanpa token ditolak (403), dan 15 order serentak mendapat nomor berbeda.
