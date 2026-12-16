<?php
class Order_controller extends Controller {
    public function tambah() {
        require_login();
        $layanan = (new Layanan_model($this->db))->semua();
        $pel = (new Pelanggan_model($this->db))->pilihan();
        $err = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idPel = (int)($_POST['id_pelanggan'] ?? 0);
            $map = []; foreach ($layanan as $l) $map[$l['id_layanan']] = $l;
            $baris = []; $total = 0; $lama = 1;
            foreach (($_POST['id_layanan'] ?? []) as $i => $idl) {
                $idl = (int)$idl; $jml = (float)str_replace(',', '.', $_POST['jumlah'][$i] ?? 0);
                $harga = (int)($_POST['harga'][$i] ?? 0);
                if (!$idl && $jml <= 0) continue;                      // baris kosong
                if (terlalu_panjang([[trim($_POST['ket'][$i] ?? ''), 255]])) { $err = 'Keterangan maksimal 255 karakter.'; break; }
                if ($jml > 9999) { $err = 'Jumlah terlalu besar.'; break; }
                if (!isset($map[$idl]) || $jml <= 0) { $err = 'Setiap baris harus punya layanan dan jumlah lebih dari 0.'; break; }
                $l = $map[$idl];
                if ($harga < $l['harga_min'] || $harga > $l['harga_max']) { $err = 'Harga ' . $l['nama_layanan'] . ' di luar tarif.'; break; }
                $sub = (int)round($jml * $harga); $total += $sub; $lama = max($lama, (int)$l['lama_pengerjaan']);
                $baris[] = [$idl, $jml, $harga, $sub, trim($_POST['ket'][$i] ?? '')];
            }
            if (!$err && !$idPel) $err = 'Pilih pelanggan.';
            if (!$err && !$baris) $err = 'Tambahkan minimal satu layanan.';
            if (!$err) {
                $no = (new Order_model($this->db))->simpan($idPel, user()['id'], $lama, $total, $baris);
                flash("Order $no tersimpan. Kirim nota ke pelanggan lewat tombol WhatsApp di bawah.");
                redirect('order/detail/' . $no);
            }
        }
        $this->view('order/tambah', ['judul' => 'Order Baru', 'layanan' => $layanan, 'pel' => $pel, 'err' => $err]);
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
        if (in_array($_POST['status'] ?? '', STATUS_LIST, true)) {
            (new Order_model($this->db))->ubahStatus($no, $_POST['status']);
            flash('Status ' . $no . ' menjadi ' . $_POST['status'] . '.');
        }
        // tujuan balik hanya dua pilihan ini, supaya tidak bisa diarahkan ke situs lain
        redirect(($_POST['kembali'] ?? '') === 'order/detail' ? 'order/detail/' . rawurlencode($no) : 'order');
    }
}
