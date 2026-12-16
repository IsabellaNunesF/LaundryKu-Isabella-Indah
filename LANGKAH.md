# LaundryKu: langkah pasang di Laragon

## A. Pasang
1. Jalankan Laragon, klik **Start All** (Apache dan MySQL hidup).
2. Salin folder `laundryku` ke `C:\laragon\www\`.
3. Buka **Database** di Laragon (HeidiSQL), sambungkan ke MySQL (user `root`, password kosong).
4. Jalankan isi `database/laundryku.sql` (File > Run SQL file, atau tempel lalu F9). Ini membuat database `laundryku`, 7 tabel, 2 pengguna, dan tarif dari wawancara.
   Salin juga `application/config/database.example.php` menjadi `application/config/database.php`.
5. Buka `http://localhost/laundryku/` (atau `http://laundryku.test` kalau Laragon membuat virtual host otomatis).
6. Masuk dengan:
   - Pemilik: `pemilik` / `pemilik123`
   - Karyawan: `karyawan1` / `karyawan123`
   Password ini sementara: saat login pertama aplikasi meminta password baru.

Sudah punya database versi lama? Backup dulu, lalu jalankan `database/migrasi_kode.sql` sekali pada database `laundryku`.

Database lama yang belum punya jadwal jemput dan antar terpisah: jalankan juga `database/migrasi_antar_jemput.sql` sekali.

Kalau koneksi gagal, cek `application/config/database.php` (host, user, password).

## B. Alur pemakaian
1. **Pelanggan**: tambah nama, nomor WhatsApp, alamat.
2. **Order Baru**: pilih pelanggan, tambah baris layanan dan jumlah (Kg atau satuan). Harga dan total terhitung otomatis. Sepatu punya rentang harga, jadi harganya bisa dipilih di antara batas.
3. **Simpan**: sistem membuat no. order (ODR001), estimasi selesai, dan token tracking.
4. **Detail order**: tekan "Kirim nota dan link tracking" (membuka WhatsApp, tinggal kirim). Pelanggan tanpa nomor WhatsApp pakai nota manual.
5. **Status**: ubah Diterima, Diproses, Selesai, Diambil atau Diantar. Saat Selesai, tekan "Kirim info cucian selesai".
6. **Pembayaran**: cash atau transfer (transfer wajib foto bukti). Nominal tidak boleh melebihi sisa. Order harus lunas sebelum Diambil atau Diantar. Pemilik bisa membatalkan pembayaran yang salah catat.
7. **Antar jemput**: centang di Order Baru atau detail order, lalu isi alamat, tanggal jemput, tanggal antar, dan karyawan.
8. **Pemilik**: ubah tarif (Layanan), lihat Laporan harian dan bulanan, kelola Pengguna.
9. **Pelanggan** membuka link tracking (`track.php?t=TOKEN`) tanpa akun.

## C. Mencoba tracking dari HP
Link `localhost` tidak bisa dibuka HP. Hubungkan HP dan laptop ke WiFi yang sama, cek IP laptop (`ipconfig`, misalnya 192.168.1.5), lalu isi `$BASE_URL_TRACK` di `application/config/database.php`:
`$BASE_URL_TRACK = 'http://192.168.1.5/laundryku';`
Link di pesan WhatsApp akan memakai alamat itu. Izinkan Apache di firewall Windows kalau HP tidak bisa membuka.

## D. Susunan MVC
| Folder / file | Isi |
|---|---|
| index.php | Front controller |
| system/core/ | Router dan Controller dasar |
| application/config/ | config, database, routes |
| application/controllers/ | Cek login, baca input, panggil model, pilih view |
| application/models/ | Query database |
| application/views/ | Tampilan HTML, header dan footer di templates/ |
| application/helpers/ | url, auth, csrf, flash, format |

| URL | Fitur |
|---|---|
| auth/login, auth/logout, auth/ganti-password | Akun |
| (alamat utama) | Beranda |
| order, order/tambah, order/detail/NOMOR | Order, nota WA, pembayaran, antar jemput |
| pelanggan | Data pelanggan |
| layanan, laporan, pengguna | Khusus pemilik |
| antar-jemput | Jadwal antar jemput |
| bukti/NAMA_FILE | Foto bukti transfer (setelah login) |
| pengembang, profil.php | Profil pengembang |
| track.php?t=TOKEN | Tracking pelanggan (tanpa login) |

URL bersih memakai `.htaccess` (mod_rewrite, sudah aktif di Laragon).
Menambah halaman: buat method di controller, buat view, lalu daftarkan di `application/config/routes.php`.
