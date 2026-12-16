<?php
class Order_controller extends Controller {
    public function tambah() {
        require_login();
        $layanan = (new Layanan_model($this->db))->semua();
        $pel = (new Pelanggan_model($this->db))->pilihan();
        $err = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idPel = (string)($_POST['id_pelanggan'] ?? '');
            ['baris' => $baris, 'total' => $total, 'lama' => $lama, 'err' => $err] = $this->hitungOrder($_POST);
            if (!$err && !$idPel) $err = 'Pilih pelanggan.';
            if (!$err && !$baris) $err = 'Tambahkan minimal satu layanan.';
            $antar = null;
            if (!$err && !empty($_POST['pakai_antar'])) ['data' => $antar, 'err' => $err] = $this->bacaAntar($_POST);
            if (!$err) {
                $no = $this->simpanOrder($idPel, $lama, $total, $baris);
                if ($antar) (new AntarJemput_model($this->db))->tambah($no, $antar);
                flash("Order $no tersimpan. Catat pembayaran, lalu kirim nota di bawahnya.");
                redirect('order/detail/' . $no);
            }
        }
        $this->view('order/tambah', ['judul' => 'Order Baru', 'layanan' => $layanan, 'pel' => $pel, 'staf' => (new Pengguna_model($this->db))->staf(), 'err' => $err]);
    }

    // Isian antar jemput: alamat, petugas, dan minimal satu dari dua jadwal.
    private function bacaAntar(array $post) {
        $al = trim($post['alamat'] ?? ''); $petugas = (string)($post['id_pengguna'] ?? '');
        $jemput = str_replace('T', ' ', $post['jadwal_jemput'] ?? ''); $antar = str_replace('T', ' ', $post['jadwal_antar'] ?? '');
        $err = '';
        if ($al === '' || ($jemput === '' && $antar === '')) $err = 'Antar jemput: isi alamat dan minimal satu tanggal.';
        elseif (($jemput !== '' && !tanggal_valid($jemput, 'Y-m-d H:i')) || ($antar !== '' && !tanggal_valid($antar, 'Y-m-d H:i'))) $err = 'Tanggal antar jemput tidak valid.';
        elseif ($jemput !== '' && $antar !== '' && $antar < $jemput) $err = 'Tanggal antar tidak boleh sebelum tanggal jemput.';
        elseif (terlalu_panjang([[$al, 255]])) $err = 'Alamat maksimal 255 karakter.';
        elseif (!in_array($petugas, array_column((new Pengguna_model($this->db))->staf(), 'id_pengguna'), true)) $err = 'Karyawan tidak ditemukan.';
        return ['data' => ['id_pengguna' => $petugas, 'alamat' => $al, 'jadwal_jemput' => $jemput ?: null, 'jadwal_antar' => $antar ?: null], 'err' => $err];
    }

    // Sequence diagram pesan 3-6: subtotal dan tanggal estimasi sebelum order disimpan.
    public function hitungSubtotal() {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method Not Allowed'); }
        $h = $this->hitungOrder($_POST);
        header('Content-Type: application/json');
        echo json_encode(['subtotal' => (object)$h['subtotal'], 'total' => $h['total'],
            'tanggalEstimasi' => $h['baris'] ? tgl($this->tanggalEstimasi($h['lama'])) : '-']);
    }

    private function tanggalEstimasi($lama) { return date('Y-m-d', strtotime("+$lama days")); }

    // Sequence diagram pesan 8-10.
    private function simpanOrder($idPel, $lama, $total, array $baris) {
        return (new Order_model($this->db))->simpan($idPel, user()['id'], $this->tanggalEstimasi($lama), $total, $baris);
    }

    // Dipakai untuk pratinjau dan penyimpanan, supaya angkanya selalu sama. Baris yang salah dilewati.
    private function hitungOrder(array $post) {
        $layanan = new Layanan_model($this->db);
        $baris = []; $subtotal = []; $total = 0; $lama = 1; $err = '';
        foreach ((array)($post['id_layanan'] ?? []) as $i => $idl) {
            $idl = (string)$idl; $jml = round((float)str_replace(',', '.', $post['jumlah'][$i] ?? 0), 2);
            $harga = (int)($post['harga'][$i] ?? 0); $ket = trim($post['ket'][$i] ?? '');
            if (!$idl && $jml <= 0) continue;                      // baris kosong
            $tarif = $idl ? $layanan->ambilTarif($idl) : false;
            if (terlalu_panjang([[$ket, 255]])) $salah = 'Keterangan maksimal 255 karakter.';
            elseif ($jml > 9999) $salah = 'Jumlah terlalu besar.';
            elseif (!$tarif || $jml <= 0) $salah = 'Setiap baris harus punya layanan dan jumlah lebih dari 0.';
            elseif ($harga !== (int)$tarif['harga_min']) $salah = 'Harga ' . $tarif['nama_layanan'] . ' tidak sesuai tarif.';
            else $salah = '';
            if ($salah) { $err = $err ?: $salah; continue; }
            $sub = (int)round($jml * $harga); $total += $sub; $lama = max($lama, (int)$tarif['lama_pengerjaan']);
            $subtotal[$i] = $sub; $baris[] = [$idl, $jml, $harga, $sub, $ket];
        }
        return compact('baris', 'subtotal', 'total', 'lama', 'err');
    }

    public function index() {
        require_login();
        $q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? ''; $dari = $_GET['dari'] ?? ''; $sampai = $_GET['sampai'] ?? '';
        if (!tanggal_valid($dari)) $dari = '';
        if (!tanggal_valid($sampai)) $sampai = '';
        $this->view('order/index', ['judul' => 'Daftar Order', 'q' => $q, 'st' => $st, 'dari' => $dari, 'sampai' => $sampai,
            'rows' => (new Order_model($this->db))->cari($q, $st, $dari, $sampai)]);
    }

    public function detail($no) {
        require_login();
        $order = new Order_model($this->db); $pembayaran = new Pembayaran_model($this->db); $antar = new AntarJemput_model($this->db);
        $o = $order->find($no);
        if (!$o) { http_response_code(404); exit('Order tidak ditemukan.'); }
        $dibayar = $pembayaran->totalDibayar($no); $sisa = $o['total'] - $dibayar;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $aksi = $_POST['aksi'] ?? '';
            if ($aksi === 'bayar') $this->bayar($no, $sisa);
            elseif ($aksi === 'batal_bayar') $this->batalBayar($no);
            elseif ($aksi === 'antar' && !empty($_POST['pakai_antar'])) {
                ['data' => $d, 'err' => $err] = $this->bacaAntar($_POST);
                // sekali dicatat, atau cucian sudah keluar, antar jemput tidak bisa diisi lagi
                if (in_array($o['status'], ['Diambil', 'Diantar'], true) || $antar->untukOrder($no)) flash("Antar jemput order $no tidak bisa diisi lagi.", 'err');
                elseif ($err) flash($err, 'err');
                else { $antar->tambah($no, $d); flash('Antar jemput dicatat.'); }
            }
            redirect('order/detail/' . rawurlencode($no));
        }

        $det = $order->detail($no);
        $link = link_tracking($o['token_tracking']);
        $bay = $pembayaran->untukOrder($no);
        $pesanNota = $this->susunNota($o, $det, $bay, $dibayar, $link);
        $pesanSelesai = "Halo {$o['nama']}, cucian Anda (No. Order $no) di Laundry Salma sudah selesai. Silakan diambil atau tunggu pengantaran.\nStatus: $link";

        $this->view('order/detail', ['judul' => 'Order ' . $no, 'no' => $no, 'o' => $o, 'dibayar' => $dibayar, 'sisa' => $sisa, 'det' => $det,
            'bay' => $bay, 'aj' => $antar->untukOrder($no), 'staf' => (new Pengguna_model($this->db))->staf(),
            'link' => $link, 'pesanNota' => $pesanNota, 'pesanSelesai' => $pesanSelesai, 'punyaHp' => wa_nomor($o['no_hp']) !== '']);
    }

    // Nota elektronik: ditampilkan di layar dan dikirim lewat WhatsApp. *teks* berarti tebal.
    private function susunNota(array $o, array $det, array $bay, $dibayar, $link) {
        $rp = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
        $garis = '---------------------------';
        $n = ['*NOTA ELEKTRONIK*', '*Laundry Salma*', 'Jl. Tj. Bunga, Air Itam, Pangkalpinang', $garis,
            'Pelanggan Yth,', $o['nama'], '', 'Berikut detail pesanan Anda:', $garis,
            'Kasir : ' . $o['petugas'], 'No Nota : ' . $o['no_order'],
            'Masuk : ' . tgl_nota($o['tgl_terima'], true), 'Selesai : ' . tgl_nota($o['tgl_estimasi'], true) . ' (estimasi)', ''];
        foreach ($det as $d) {
            $jumlah = str_replace('.', ',', (string)(float)$d['jumlah']) . ($d['kategori'] === 'Kiloan' ? ' Kg' : '');
            $n[] = "✅ *{$d['nama_layanan']} {$d['paket_ukuran']}*";
            $n[] = $jumlah . ' x ' . $rp($d['harga_satuan']) . ' = *' . $rp($d['subtotal']) . '*';
            if ($d['keterangan'] !== null && $d['keterangan'] !== '') $n[] = 'Ket: ' . $d['keterangan'];
        }
        array_push($n, $garis, '*Detail Pembayaran:*');
        foreach ($bay as $b) $n[] = tgl_nota($b['tgl_bayar']) . '   ' . $rp($b['nominal']) . " ({$b['metode']})";
        if (!$bay) $n[] = 'Belum ada pembayaran';
        array_push($n, $garis, 'Total = *' . $rp($o['total']) . '*', 'Sisa Pembayaran = *' . $rp(max(0, $o['total'] - $dibayar)) . '*', $garis,
            '*=== ' . status_bayar($o['total'], $dibayar) . ' ===*', 'Pantau status cucian:', $link, $garis, 'Terima kasih, Laundry Salma');
        return implode("\n", $n);
    }

    private function bayar($no, $sisa) {
        $nom = angka_rupiah($_POST['nominal'] ?? ''); $metode = $_POST['metode'] === 'Transfer' ? 'Transfer' : 'Cash'; $file = null; $err = '';
        $tanggal = ($_POST['tgl_bayar'] ?? '') ?: date('Y-m-d');
        if ($nom <= 0) $err = 'Nominal harus lebih dari 0.';
        elseif (!tanggal_valid($tanggal)) $err = 'Tanggal bayar tidak valid.';
        elseif ($tanggal > date('Y-m-d')) $err = 'Tanggal bayar tidak boleh di masa depan.';
        elseif (user()['peran'] !== 'Pemilik' && $tanggal !== date('Y-m-d')) $err = 'Karyawan hanya bisa mencatat pembayaran hari ini.';
        elseif ($nom > $sisa) $err = 'Nominal melebihi sisa tagihan (' . rupiah($sisa) . ').';
        elseif ($metode === 'Transfer' && (empty($_FILES['bukti']['name']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK)) $err = 'Foto bukti transfer wajib diunggah.';
        if (!$err && !empty($_FILES['bukti']['name'])) {
            $f = $_FILES['bukti']; $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
            if (!$ext || $f['size'] > 2 * 1024 * 1024) $err = 'Bukti harus berupa JPG atau PNG, maksimal 2 MB.';
            else {
                $file = $no . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (!move_uploaded_file($f['tmp_name'], FCPATH . 'uploads/bukti/' . $file)) $err = 'Foto gagal disimpan, pembayaran belum dicatat. Coba lagi.';
            }
        }
        if ($err) flash($err, 'err');
        elseif ((new Pembayaran_model($this->db))->tambah($no, user()['id'], $tanggal, $metode, $nom, $file)) flash('Pembayaran dicatat.');
        else {
            if ($file) @unlink(FCPATH . 'uploads/bukti/' . $file);
            flash('Order ini baru saja dibayar dari tempat lain. Periksa sisa tagihan.', 'err');
        }
    }

    // Koreksi salah catat, khusus pemilik. Foto buktinya ikut dibuang.
    private function batalBayar($no) {
        require_owner();
        $file = (new Pembayaran_model($this->db))->hapus($no, (string)($_POST['id_bayar'] ?? ''));
        if ($file === false) { flash('Pembayaran tidak ditemukan.', 'err'); return; }
        if ($file) @unlink(FCPATH . 'uploads/bukti/' . basename($file));
        $pesan = 'Pembayaran dibatalkan.';
        // cucian tidak boleh tercatat Diambil/Diantar kalau jadi belum lunas
        $order = new Order_model($this->db); $o = $order->find($no);
        if (in_array($o['status'], ['Diambil', 'Diantar'], true) && (new Pembayaran_model($this->db))->totalDibayar($no) < $o['total']) {
            $order->ubahStatus($no, 'Selesai');
            $alasan = "Status $no dikembalikan dari {$o['status']} ke Selesai: pembayaran dibatalkan, order belum lunas.";
            file_put_contents(APPPATH . 'catatan_status.log', date('Y-m-d H:i:s') . ' ' . user()['id'] . " $alasan\n", FILE_APPEND | LOCK_EX);
            $pesan .= " $alasan";
        }
        flash($pesan);
    }

    public function hapus() {
        $no = $_POST['id'] ?? '';
        $ok = $this->prosesHapus(fn() => (new Order_model($this->db))->hapus($no), "Order $no dihapus.", 'Order yang sudah ada pembayarannya tidak boleh dihapus.');
        redirect($ok ? 'order' : 'order/detail/' . rawurlencode($no));
    }

    public function status() {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method Not Allowed'); }
        $no = $_POST['no'] ?? '';
        $baru = $_POST['status'] ?? '';
        $order = new Order_model($this->db);
        $o = $order->find($no);
        if ($o && in_array($baru, STATUS_LIST, true)) {
            $sisa = $o['total'] - (new Pembayaran_model($this->db))->totalDibayar($no);
            // cucian yang sudah keluar tidak boleh mundur lagi; cucian hanya boleh keluar kalau sudah lunas
            if (in_array($o['status'], ['Diambil', 'Diantar'], true)) flash("Order $no sudah {$o['status']}, statusnya tidak bisa diubah lagi.", 'err');
            elseif ($sisa > 0 && in_array($baru, ['Diambil', 'Diantar'], true)) flash("Order $no belum lunas, sisa " . rupiah($sisa) . ". Lunasi dulu sebelum $baru.", 'err');
            else { $order->ubahStatus($no, $baru); flash('Status ' . $no . ' menjadi ' . $baru . '.'); }
        }
        // tujuan balik hanya dua pilihan ini, supaya tidak bisa diarahkan ke situs lain
        redirect(($_POST['kembali'] ?? '') === 'order/detail' ? 'order/detail/' . rawurlencode($no) : 'order');
    }
}
