<?php
class Order_controller extends Controller {
    public function tambah() {
        require_login();
        $layanan = (new Layanan_model($this->db))->semua();
        $pel = (new Pelanggan_model($this->db))->pilihan();
        $err = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idPel = (int)($_POST['id_pelanggan'] ?? 0);
            ['baris' => $baris, 'total' => $total, 'lama' => $lama, 'err' => $err] = $this->hitungOrder($_POST);
            if (!$err && !$idPel) $err = 'Pilih pelanggan.';
            if (!$err && !$baris) $err = 'Tambahkan minimal satu layanan.';
            if (!$err) {
                $no = $this->simpanOrder($idPel, $lama, $total, $baris);
                flash("Order $no tersimpan. Kirim nota ke pelanggan lewat tombol WhatsApp di bawah.");
                redirect('order/detail/' . $no . '?baru=1');
            }
        }
        $this->view('order/tambah', ['judul' => 'Order Baru', 'layanan' => $layanan, 'pel' => $pel, 'err' => $err]);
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
            $idl = (int)$idl; $jml = (float)str_replace(',', '.', $post['jumlah'][$i] ?? 0);
            $harga = (int)($post['harga'][$i] ?? 0); $ket = trim($post['ket'][$i] ?? '');
            if (!$idl && $jml <= 0) continue;                      // baris kosong
            $tarif = $idl ? $layanan->ambilTarif($idl) : false;
            if (terlalu_panjang([[$ket, 255]])) $salah = 'Keterangan maksimal 255 karakter.';
            elseif ($jml > 9999) $salah = 'Jumlah terlalu besar.';
            elseif (!$tarif || $jml <= 0) $salah = 'Setiap baris harus punya layanan dan jumlah lebih dari 0.';
            elseif ($harga < $tarif['harga_min'] || $harga > $tarif['harga_max']) $salah = 'Harga ' . $tarif['nama_layanan'] . ' di luar tarif.';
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
            elseif ($aksi === 'antar') {
                $al = trim($_POST['alamat']); $jd = str_replace('T', ' ', $_POST['jadwal'] ?? '');
                $petugas = (int)($_POST['id_pengguna'] ?? 0);
                if ($al === '' || !tanggal_valid($jd, 'Y-m-d H:i')) flash('Alamat dan jadwal wajib diisi dengan benar.', 'err');
                elseif (terlalu_panjang([[$al, 255]])) flash('Alamat maksimal 255 karakter.', 'err');
                elseif (!in_array($petugas, array_map('intval', array_column((new Pengguna_model($this->db))->staf(), 'id_pengguna')), true)) flash('Karyawan tidak ditemukan.', 'err');
                else { $antar->tambah($no, $petugas, $al, $jd); flash('Antar jemput dicatat.'); }
            }
            redirect('order/detail/' . rawurlencode($no));
        }

        $det = $order->detail($no);
        $link = link_tracking($o['token_tracking']);
        $baris = '';
        foreach ($det as $d) $baris .= '- ' . $d['nama_layanan'] . ' ' . $d['paket_ukuran'] . ' ' . (float)$d['jumlah'] . ($d['kategori'] === 'Kiloan' ? ' Kg' : '') . ' x ' . rupiah($d['harga_satuan']) . ' = ' . rupiah($d['subtotal']) . "\n";
        $pesanNota = "Halo {$o['nama']}, ini nota dari Laundry Salma.\nNo. Order: $no\nTanggal terima: " . tgl($o['tgl_terima']) . "\n$baris" . "Total: " . rupiah($o['total']) . "\nEstimasi selesai: " . tgl($o['tgl_estimasi']) . "\nPantau status cucian: $link";
        $pesanSelesai = "Halo {$o['nama']}, cucian Anda (No. Order $no) di Laundry Salma sudah selesai. Silakan diambil atau tunggu pengantaran.\nStatus: $link";

        $this->view('order/detail', ['judul' => 'Order ' . $no, 'no' => $no, 'o' => $o, 'dibayar' => $dibayar, 'sisa' => $sisa, 'det' => $det,
            'bay' => $pembayaran->untukOrder($no), 'aj' => $antar->untukOrder($no), 'staf' => (new Pengguna_model($this->db))->staf(),
            'link' => $link, 'pesanNota' => $pesanNota, 'pesanSelesai' => $pesanSelesai, 'punyaHp' => wa_nomor($o['no_hp']) !== '']);
    }

    private function bayar($no, $sisa) {
        $nom = (int)$_POST['nominal']; $metode = $_POST['metode'] === 'Transfer' ? 'Transfer' : 'Cash'; $file = null; $err = '';
        $tanggal = ($_POST['tgl_bayar'] ?? '') ?: date('Y-m-d');
        if ($nom <= 0) $err = 'Nominal harus lebih dari 0.';
        elseif (!tanggal_valid($tanggal)) $err = 'Tanggal bayar tidak valid.';
        elseif ($nom > $sisa) $err = 'Nominal melebihi sisa tagihan (' . rupiah($sisa) . ').';
        elseif ($metode === 'Transfer' && (empty($_FILES['bukti']['name']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK)) $err = 'Foto bukti transfer wajib diunggah.';
        if (!$err && !empty($_FILES['bukti']['name'])) {
            $f = $_FILES['bukti']; $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
            if (!$ext || $f['size'] > 2 * 1024 * 1024) $err = 'Bukti harus berupa JPG atau PNG, maksimal 2 MB.';
            else { $file = $no . '_' . bin2hex(random_bytes(4)) . '.' . $ext; move_uploaded_file($f['tmp_name'], FCPATH . 'uploads/bukti/' . $file); }
        }
        if ($err) flash($err, 'err');
        else { (new Pembayaran_model($this->db))->tambah($no, user()['id'], $tanggal, $metode, $nom, $file); flash('Pembayaran dicatat.'); }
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
        if ($o && $baru !== $o['status']) {
            $lunas = (new Pembayaran_model($this->db))->totalDibayar($no) >= $o['total'];
            if (!in_array($baru, status_pilihan($o['status']), true)) flash("Status $no tidak bisa diubah dari {$o['status']} menjadi itu.", 'err');
            elseif (in_array($baru, ['Diambil', 'Diantar'], true) && !$lunas && user()['peran'] !== 'Pemilik') flash("Order $no belum lunas. Catat pembayaran dulu.", 'err');
            else { $order->ubahStatus($no, $baru); flash('Status ' . $no . ' menjadi ' . $baru . '.'); }
        }
        // tujuan balik hanya dua pilihan ini, supaya tidak bisa diarahkan ke situs lain
        redirect(($_POST['kembali'] ?? '') === 'order/detail' ? 'order/detail/' . rawurlencode($no) : 'order');
    }
}
