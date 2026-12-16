# LaundryKu-Isabella-Indah
Pengembangan web sistem informasi LaundryKu (mata kuliah Metodologi Pengembangan Sistem Informasi).

Aplikasi pencatatan order laundry untuk Laundry Salma: pelanggan, layanan dan tarif, order, pembayaran, antar jemput, laporan, dan halaman tracking pelanggan.

Cara memasang dan memakai: [LANGKAH.md](LANGKAH.md).


## Aturan yang berlaku sekarang
- Status: bebas dipilih di antara Diterima, Diproses, Selesai, Diambil, Diantar. Order harus lunas sebelum Diambil atau Diantar, untuk semua pengguna.
- Pembayaran: boleh kapan saja, tidak melebihi sisa. Karyawan hanya bertanggal hari ini; pemilik boleh tanggal lampau.
- Hapus dan batalkan pembayaran: khusus pemilik. Order yang punya pembayaran tidak bisa dihapus.

Catatan tahap di bawah adalah riwayat; kalau berbeda, ikuti aturan di atas.

## Backup database
`C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump -u root -r laundryku-backup.sql laundryku`

### Sebelum migrasi database lama
1. Backup dulu dengan perintah `mysqldump` di atas, simpan di luar folder aplikasi.
2. Jalankan `database/migrasi_kode.sql`, lalu `database/migrasi_antar_jemput.sql`, masing-masing **hanya sekali**.
3. Error `migrasi sudah pernah dijalankan` berarti tidak ada yang diubah.
4. Kalau migrasi gagal di tengah, jangan diulang. Pulihkan dulu: `mysql -u root laundryku -e "DROP DATABASE laundryku; CREATE DATABASE laundryku"`, lalu `mysql -u root laundryku < laundryku-backup.sql`.

Simpan hasilnya di luar folder aplikasi dan jangan di-commit, karena berisi data pelanggan. Foto bukti di `uploads/bukti/` disalin terpisah.

## Catatan pengembangan

### Tahap 1: MVC dan perbaikan keamanan dasar
- Kode dipisah menjadi model (`app/models`), view (`app/views`), dan controller (`app/controllers`) dengan satu pintu masuk `index.php`.
- Semua form POST memakai token CSRF.
- Nomor order dikunci dengan `GET_LOCK` agar tidak kembar, dan penyimpanan order di-rollback jika gagal.
- Detail error masuk ke log server, tidak ditampilkan di browser.
- Pengujian: halaman hasil MVC dibandingkan dengan versi lama, POST tanpa token ditolak (403), dan 15 order serentak mendapat nomor berbeda.

### Tahap 2: keamanan repositori publik
- `application/config/database.php` tidak disimpan di git. Salin `application/config/database.example.php` menjadi `application/config/database.php`.
- Data contoh tidak memakai nama asli.
- Password bawaan hanya sementara: pengguna wajib menggantinya (minimal 8 karakter) saat login pertama.
- Semua pengguna bisa mengganti password sendiri lewat tautan "Ganti password".
- Pengujian: dengan password bawaan semua halaman dialihkan ke ganti password, dan terbuka setelah password diganti.

### Tahap 3: struktur mengikuti acuan dan URL bersih
- Susunan folder menjadi `system/core` (Router, Controller) dan `application` (config, controllers, models, views, helpers).
- Semua rute didaftarkan di `application/config/routes.php`; URL menjadi seperti `/laundryku/order/detail/LK-261216-001`.
- Konfigurasi database pindah ke `application/config/database.php` (salin dari `database.example.php`).
- Akses database tetap memakai PDO (acuan memakai mysqli) supaya query yang sudah teruji tidak ditulis ulang.
- Link tracking lama `track.php?t=...` tetap berlaku.
- Pengujian lewat Apache: semua menu 200, semua link dan CSS ditemukan, alur order sampai tracking berjalan.

### Tahap 4: logout, pesan kesalahan, dan validasi
- Logout hanya lewat tombol (POST dengan token CSRF) dan menghapus cookie sesi.
- Pesan kesalahan tampil merah, pesan berhasil tampil hijau.
- Input divalidasi di server: panjang teks sesuai kolom database, tanggal, jumlah, nomor WhatsApp, dan petugas antar jemput. Password minimal 8 karakter.
- Aksi yang mengubah data menolak method selain POST (405).
- Pengujian: input tidak valid ditolak dengan pesan merah tanpa error server dan tanpa menambah data.

### Tahap 5: foto bukti transfer terlindungi
- Folder `uploads/` tidak bisa dibuka langsung dari browser.
- Foto bukti dibuka lewat `bukti/NAMA_FILE`, hanya setelah login.
- Pengujian: tamu dialihkan ke login, akses langsung ke `uploads/` ditolak (403), pengguna yang login bisa melihat foto.

### Tahap 6: tampilan AdminLTE
- Tampilan memakai AdminLTE 2.4.18 (lisensi MIT) seperti acuan, dengan menu samping dan tabel yang bisa dicari.
- Berkas yang dipakai disalin ke `assets/adminlte/`, jadi tidak perlu folder template terpisah.
- Penyesuaian ada di `assets/app.css`. Halaman pelanggan diperbarui pada tahap 8.

### Tahap 7: hapus data dan lihat nota
- Pemilik bisa menghapus pelanggan, layanan, pengguna, dan order. Karyawan tidak bisa.
- Data yang sudah dipakai tidak bisa dihapus. Order yang sudah ada pembayarannya tetap disimpan agar pembukuan utuh.
- Nomor order baru diambil dari nomor terbesar hari itu, supaya tidak bentrok setelah ada order yang dihapus.
- Nota bisa dilihat di layar pada halaman detail order.
- Akun yang dihapus langsung keluar dari aplikasi.

### Tahap 8: tampilan baru mengikuti acuan
- Halaman login dan tracking pelanggan memakai template Zay (TemplateMo), sama seperti halaman publik pada repo acuan.
- Halaman admin tetap AdminLTE, dengan warna Zay (hijau dan gelap) dan kartu ringkasan berikon di Beranda.
- Penyesuaian warna ada di `assets/app.css` (admin) dan `assets/publik.css` (pelanggan).

### Tahap 9: alur order sesuai sequence diagram
- Form order menampilkan subtotal, total, dan tanggal estimasi sebelum disimpan. Angkanya dihitung oleh controller (`order/hitung`), sama dengan yang dipakai saat menyimpan.
- Nama method mengikuti diagram: `hitungSubtotal`, `ambilTarif`, `simpanOrder`, `buatNoOrder`, `buatToken`.
- Nota langsung terbuka setelah order disimpan.
- Struktur tabel sudah sesuai ERD, tidak ada perubahan database.

### Tahap 10: alur status sesuai activity diagram
- Karyawan hanya bisa memajukan status satu langkah: Diterima, Diproses, Selesai, lalu Diambil atau Diantar.
- Order harus lunas sebelum karyawan menandainya Diambil atau Diantar.
- Pemilik tetap bisa mengubah status ke mana saja untuk koreksi.
- Tombol "Kirim info cucian selesai" hanya muncul saat status Selesai.

### Tahap 11: menyesuaikan dengan perancangan laporan (menggantikan aturan Tahap 10)
- Status boleh diubah ke tahap mana pun dari lima status: Diterima, Diproses, Selesai, Diambil, Diantar.
- Pembayaran boleh dicatat kapan saja. Order yang belum lunas hanya diberi peringatan "Belum lunas", tidak diblokir.
- Tombol "Kirim info cucian selesai" tetap hanya muncul saat status Selesai.
- Struktur database tetap 7 tabel sesuai skema 3.2.

### Tahap 12: logo sebagai watermark
- Logo Laundry Salma dipotong bulat (`assets/img/logo-bulat.png`).
- Logo tampil sebagai watermark halus di tengah semua halaman, termasuk login, tracking pelanggan, dan nota di layar.
- Nota yang dikirim lewat WhatsApp berupa teks, jadi tidak memuat watermark.

### Tahap 13: nota elektronik
- Urutan halaman detail order: rincian dan subtotal, pembayaran, lalu nota dan tombol WhatsApp.
- Nota berisi kasir, nomor nota, tanggal masuk dan estimasi, rincian layanan, riwayat pembayaran, total, dan sisa.
- Status pembayaran pada nota: LUNAS, DP (baru dibayar sebagian), atau BELUM LUNAS (belum ada pembayaran). Daftar order memakai istilah yang sama.

### Tahap 14: nota tertutup
- Draf nota baru muncul setelah "Lihat nota" diklik.

### Tahap 15: profil pengembang
- Menu "Profil Pengembang" di sidebar tampil di dalam aplikasi; `profil.php` tetap bisa dibuka publik. Nota WhatsApp tidak memuat profil.
- `profil.php` halaman publik tanpa login dan tidak diindeks mesin pencari.
- Foto diletakkan sendiri di `assets/dev/isabella.jpg` dan `assets/dev/indah.jpg`. Foto tidak ikut ke git.

### Tahap 16: wajib lunas sebelum diambil atau diantar
- Order yang belum lunas tidak bisa diubah ke status Diambil atau Diantar, berlaku untuk semua pengguna. Aturan ini menggantikan "hanya peringatan" pada Tahap 11.
- Status lain tetap bebas dipilih, dan pembayaran tetap boleh dicatat kapan saja.

### Tahap 17: perbaikan NIM
- NIM di halaman profil pengembang dibetulkan.

### Tahap 18: tanggal memakai WIB
- Aplikasi memakai zona waktu Asia/Jakarta, jadi order sebelum pukul 07.00 tidak lagi bertanggal kemarin.

### Tahap 19: pembayaran bisa dibatalkan
- Pemilik bisa membatalkan pembayaran yang salah catat di halaman detail order. Foto buktinya ikut dihapus.
- Karyawan tidak bisa. Kalau order sudah Diambil atau Diantar, pemilik perlu mencatat pembayaran yang benar.

### Tahap 20: mencegah order dobel
- Tombol "Simpan order" dimatikan setelah klik pertama.

### Tahap 21: berat dua angka desimal
- Berat seperti 2,35 kg diterima. Jumlah dibulatkan ke 2 desimal sebelum subtotal dihitung, sama dengan database.

### Tahap 22: panduan pemasangan dipulihkan
- `LANGKAH.md` dipulihkan dari riwayat git dan disesuaikan dengan aturan sekarang.

### Tahap 23: folder .git tidak bisa dibuka
- Semua path berawalan titik ditolak (403), jadi riwayat kode tidak bisa diunduh lewat WiFi.

### Tahap 24: batas percobaan login
- Setelah 5 kali salah password, akun itu dijeda 5 menit untuk alamat IP tersebut.

### Tahap 25: tanggal bayar dibatasi
- Tanggal setelah hari ini ditolak. Karyawan hanya bisa mencatat pembayaran bertanggal hari ini.

### Tahap 26: gagal simpan foto
- Kalau foto bukti gagal disimpan, pembayaran tidak dicatat dan muncul pesan.

### Tahap 27: nomor WhatsApp tanpa angka 0
- Nomor berawalan 8 juga diberi awalan 62.

### Tahap 28: ganti password mengeluarkan sesi lama
- Setelah password diganti, perangkat lain yang memakai akun itu harus masuk lagi.
- Sekali setelah pembaruan ini, semua pengguna diminta masuk ulang.

### Tahap 29: tes di dalam repo
- `php tests/alur_test.php` menguji order, pembayaran, status, login, dan sesi. MySQL harus hidup.
- Tes memakai database sementara `laundryku_test`, jadi data asli tidak disentuh.

### Tahap 30: pembayaran serentak
- Baris order dikunci saat membayar, dan sisa tagihan dihitung ulang di dalam kunci.

### Tahap 31: keterangan 200 order terbaru
- Daftar order memberi tahu kalau hanya 200 data terbaru yang tampil.

### Tahap 32: satu query tarif
- `ambilTarif` memanggil `find`, jadi query tarif hanya di satu tempat.

### Tahap 33: pengaturan tidak terpakai dihapus
- `index_page` dihapus. Aplikasi memang memerlukan mod_rewrite.

### Tahap 34: ringkasan aturan dan backup di README
- Aturan yang berlaku sekarang dan cara backup ditulis di bagian atas README.

### Tahap 35: peringatan link tracking lokal
- Muncul peringatan kalau link tracking memakai `localhost`, `127.0.0.1`, atau `.test`.

### Tahap 36: kode data
- Nomor order baru berbentuk ODR001, berurutan terus. Order lama tetap memakai nomor LK-.
- Kode tampil di aplikasi: PEL (pelanggan), LYN (layanan), PGN (pengguna), BYR (pembayaran), KJA (antar jemput). Kode dibentuk dari ID, struktur database tidak berubah.

### Tahap 37: kode tersimpan di database
- ID berbentuk US001 (pengguna), PLG001 (pelanggan), KL001 (layanan), ODR001 (order), DODR001 (detail order), BYR001 (pembayaran), AJ001 (antar jemput). Menggantikan Tahap 36.
- Kolom ID berubah dari INT menjadi VARCHAR(10). Tabel tetap 7.
- Database lama: backup, lalu jalankan `database/migrasi_kode.sql` sekali setelah `git pull`. Order lama ikut dinomori ulang menjadi ODR.

### Tahap 38: kolom order selesai
- Daftar order menampilkan "Order selesai" untuk order yang sudah Diambil atau Diantar.

### Tahap 39: nominal pembayaran dalam rupiah
- Kolom nominal tampil sebagai `Rp 150.000,00` saat diisi.

### Tahap 40: tampilan minimalis
- Warna diambil dari logo, latar terang, garis tipis tanpa bayangan. Hanya CSS yang berubah; alur dan isi halaman tetap.

### Tahap 41: logo LaundryKu
- Logo baru (tanpa tulisan "Sistem Informasi Laundry") di bilah atas, login, lacak, dan profil.
- Watermark diganti logo ini, lebih kecil, diam di tengah layar saat digulir, termasuk saat nota dibuka. Menggantikan watermark Tahap 12.

### Tahap 42: merapikan tabel dan form
- Kotak cari ganda di halaman Pelanggan dihapus.
- Tombol form diberi jarak, isi tabel sejajar tengah, tombol Ubah dan Hapus rata kanan.

### Tahap 43: menu samping diam
- Logo di bilah atas digeser ke kiri. Bilah atas dan menu samping tidak ikut tergulir.

### Tahap 44: foto di profil pengembang
- Kedua pengembang tampil bersebelahan, foto persegi panjang bersudut tumpul, nama dan NIM di bawahnya. Foto tetap tidak ikut git.

### Tahap 45: jarak di profil pengembang
- Jarak antar kartu dan di dalam kartu diperlebar.

### Tahap 46: jadwal jemput dan antar terpisah
- Tabel `antar_jemput` punya `jadwal_jemput` dan `jadwal_antar` (menggantikan `jadwal`). Tabel tetap 7.
- Isian muncul setelah "Pakai antar jemput" dicentang, di Order Baru dan detail order, disertai estimasi selesai.
- Database lama: backup, lalu jalankan `database/migrasi_antar_jemput.sql` sekali.

### Tahap 47: penjaga migrasi
- `migrasi_kode.sql` berhenti dengan pesan "migrasi sudah pernah dijalankan" kalau dijalankan lagi, tanpa mengubah data atau foreign key.
- README memuat langkah backup dan pemulihan migrasi.

### Tahap 48: penomoran ulang hanya order LK
- Migrasi hanya menomori ulang order `LK-`, melanjutkan nomor `ODR` terbesar. Order `ODR` tidak disentuh.
- Versi pertama tahap ini menghasilkan nomor seperti `ODR2.0`; sudah diperbaiki.

### Tahap 49: batal bayar mengembalikan status
- Kalau pembayaran dibatalkan dan order Diambil/Diantar jadi belum lunas, statusnya kembali ke Selesai. Alasannya tampil di layar dan dicatat di `application/catatan_status.log` (tidak ikut git).
- Kolom "Order" menulis "Selesai" hanya kalau Diambil/Diantar dan lunas.

### Tahap 50: tes migrasi
- `tests/alur_test.php` menjalankan migrasi pada database skema lama (`tests/skema_lama.sql`), memeriksa kode, nomor order, 8 foreign key, lalu memastikan jalan kedua tidak merusak data.
- Folder sementara tes dibuat unik, supaya catatan jeda login dari run sebelumnya tidak mengunci akun tes.

### Tahap 51: kursor nominal tetap di tempat
- Mengetik atau menghapus angka di tengah nominal tidak lagi melompatkan kursor ke belakang.

### Tahap 52: menghapus kode tidak terpakai
- Pencarian `$q` di Pelanggan dan logo lama `logo-bulat.png` dihapus.
- Gaya profil pengembang disatukan di `assets/profil.css`.

### Tahap 53: status order yang sudah keluar dikunci
- Order berstatus Diambil/Diantar tidak bisa diubah lagi. Pilihan statusnya juga disembunyikan di Daftar Order dan detail order. Satu-satunya jalan kembali ke Selesai: pemilik membatalkan pembayaran.

### Tahap 54: harga maksimal dihapus
- Layanan hanya punya satu harga. Harga di Order Baru tidak bisa diubah. Cuci Sepatu jadi Rp35.000.
- Kolom `harga_max` masih ada di database (diisi sama dengan harga) supaya skema tidak berubah.

### Tahap 55: judul laporan
- Judul Laporan menampilkan tanggal atau bulan lagi; variabel di loop menu diganti nama.

### Tahap 56: huruf 16px di admin
- Isian 16px supaya iPhone tidak memperbesar layar, teks 16px, label minimal 14px.

### Tahap 57: sasaran ketuk 44px
- Link, tombol, centang, halaman tabel, dan tombol menu minimal 44px.

### Tahap 58: tabel jadi kartu di HP
- Di bawah 768px: baris layanan, Daftar Order, detail order, dan Pelanggan tampil sebagai kartu.

### Tahap 59: bayangan geser laporan
- Tabel Laporan diberi bayangan di tepi kanan selama masih bisa digeser.

### Tahap 60: header satu baris dan menu tertutup
- Header HP satu baris (nama pengguna jadi ikon), menu samping tertutup otomatis di bawah 992px.

### Tahap 61: tracking di HP kecil
- Label tahap paling banyak dua baris; link footer minimal 44px.

### Tahap 62: tabel Beranda di HP
- Padding tabel Beranda dikurangi supaya kolom Status tidak terpotong.

### Tahap 63: watermark di belakang isi
- Watermark pindah ke belakang teks, kartu, dan menu samping.
- Kartu dan tabel dibuat tembus sebagian supaya logo tetap kelihatan di tengah.

### Tahap 64: tulisan TemplateMo dihapus
- Footer login dan tracking hanya menulis "Laundry Salma".

### Tahap 65: tanda dan kunci antar jemput
- Halaman Antar Jemput punya kolom Tanda: "Telah dijemput" (status order sudah lewat Diterima) dan "Telah diantar" (status Diantar).
- Antar jemput hanya bisa diisi sekali per order, dan tidak bisa diisi kalau order sudah Diambil/Diantar.
