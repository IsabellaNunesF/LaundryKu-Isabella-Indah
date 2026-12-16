# LaundryKu: langkah pasang di Laragon

## A. Pasang
1. Jalankan Laragon, klik **Start All** (Apache dan MySQL hidup).
2. Salin folder `laundryku` ke `C:\laragon\www\`.
3. Buka **Database** di Laragon (HeidiSQL), sambungkan ke MySQL (user `root`, password kosong).
4. Jalankan isi `database/laundryku.sql` (File > Run SQL file, atau tempel lalu F9). Ini membuat database `laundryku`, 7 tabel, 2 pengguna, dan tarif dari wawancara.
   Salin juga `config/koneksi.example.php` menjadi `config/koneksi.php`.
5. Buka `http://localhost/laundryku/` (atau `http://laundryku.test` kalau Laragon membuat virtual host otomatis).
6. Masuk dengan:
   - Pemilik: `pemilik` / `pemilik123`
   - Karyawan: `karyawan1` / `karyawan123`
   Password ini sementara: saat login pertama aplikasi meminta password baru.

Kalau koneksi gagal, cek `config/koneksi.php` (host, user, password).

## B. Alur pemakaian
1. **Pelanggan**: tambah nama, nomor WhatsApp, alamat.
2. **Order Baru**: pilih pelanggan, tambah baris layanan dan jumlah (Kg atau satuan). Harga dan total terhitung otomatis. Sepatu punya rentang harga, jadi harganya bisa dipilih di antara batas.
3. **Simpan**: sistem membuat no. order (LK-YYMMDD-001), estimasi selesai, dan token tracking.
4. **Detail order**: tekan "Kirim nota dan link tracking" (membuka WhatsApp, tinggal kirim). Pelanggan tanpa nomor WhatsApp pakai nota manual.
5. **Status**: ubah Diterima, Diproses, Selesai, Diambil atau Diantar. Saat Selesai, tekan "Kirim info cucian selesai".
6. **Pembayaran**: cash atau transfer (transfer wajib foto bukti). Nominal tidak boleh melebihi sisa.
7. **Antar jemput**: catat alamat, jadwal, karyawan yang bertugas.
8. **Pemilik**: ubah tarif (Layanan), lihat Laporan harian dan bulanan, kelola Pengguna.
9. **Pelanggan** membuka link tracking (`track.php?t=TOKEN`) tanpa akun.

## C. Mencoba tracking dari HP
Link `localhost` tidak bisa dibuka HP. Hubungkan HP dan laptop ke WiFi yang sama, cek IP laptop (`ipconfig`, misalnya 192.168.1.5), lalu isi `$BASE_URL_TRACK` di `config/koneksi.php`:
`$BASE_URL_TRACK = 'http://192.168.1.5/laundryku';`
Link di pesan WhatsApp akan memakai alamat itu. Izinkan Apache di firewall Windows kalau HP tidak bisa membuka.

## D. Susunan MVC
Semua halaman lewat `index.php?r=...`. Kecuali `track.php`, yang tetap dipakai untuk link pelanggan.

| Folder / file | Isi |
|---|---|
| index.php | Front controller: daftar rute |
| app/models/ | Query database |
| app/controllers/ | Cek login, baca input, panggil model, pilih view |
| app/views/ | Tampilan HTML |
| app/core/helpers.php | Fungsi bantu (h, rupiah, flash, view, redirect) |
| config/koneksi.php | Koneksi database |

| Rute | Fitur | Controller |
|---|---|---|
| login, logout | Login per orang | AuthController |
| home | Beranda | HomeController |
| pelanggan | Entry data pelanggan | PelangganController |
| layanan | Layanan dan tarif (pemilik) | LayananController |
| order/baru | Entry order, nomor unik, harga otomatis | OrderController |
| order/daftar, order/status | Daftar, pencarian riwayat, ubah status | OrderController |
| order/detail | Nota WA, pembayaran, bukti transfer, antar jemput | OrderController |
| antar_jemput | Daftar jadwal antar jemput | AntarJemputController |
| laporan | Laporan harian dan bulanan (pemilik) | LaporanController |
| pengguna | Kelola pengguna (pemilik) | PenggunaController |
| track.php?t=TOKEN | Halaman tracking pelanggan (tanpa login) | TrackController |

Menambah halaman: buat method di controller, buat view, lalu daftarkan rutenya di `index.php`.
