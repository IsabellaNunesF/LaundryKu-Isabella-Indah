<?php
class OrderController extends Controller {
    public function baru() {
        require_login();
        $layanan = (new Layanan($this->db))->semua();
        $pel = (new Pelanggan($this->db))->pilihan();
        $err = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idPel = (int)($_POST['id_pelanggan'] ?? 0);
            $map = []; foreach ($layanan as $l) $map[$l['id_layanan']] = $l;
            $baris = []; $total = 0; $lama = 1;
            foreach (($_POST['id_layanan'] ?? []) as $i => $idl) {
                $idl = (int)$idl; $jml = (float)str_replace(',', '.', $_POST['jumlah'][$i] ?? 0);
                $harga = (int)($_POST['harga'][$i] ?? 0);
                if (!$idl && $jml <= 0) continue;                      // baris kosong
                if (!isset($map[$idl]) || $jml <= 0) { $err = 'Setiap baris harus punya layanan dan jumlah lebih dari 0.'; break; }
                $l = $map[$idl];
                if ($harga < $l['harga_min'] || $harga > $l['harga_max']) { $err = 'Harga ' . $l['nama_layanan'] . ' di luar tarif.'; break; }
                $sub = (int)round($jml * $harga); $total += $sub; $lama = max($lama, (int)$l['lama_pengerjaan']);
                $baris[] = [$idl, $jml, $harga, $sub, trim($_POST['ket'][$i] ?? '')];
            }
            if (!$err && !$idPel) $err = 'Pilih pelanggan.';
            if (!$err && !$baris) $err = 'Tambahkan minimal satu layanan.';
            if (!$err) {
                $no = (new Order($this->db))->simpan($idPel, user()['id'], $lama, $total, $baris);
                flash("Order $no tersimpan. Kirim nota ke pelanggan lewat tombol WhatsApp di bawah.");
                redirect('order/detail&no=' . $no);
            }
        }
        view('order/baru', ['judul' => 'Order Baru', 'layanan' => $layanan, 'pel' => $pel, 'err' => $err]);
    }

    public function daftar() {
        require_login();
        $q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? ''; $dari = $_GET['dari'] ?? ''; $sampai = $_GET['sampai'] ?? '';
        view('order/daftar', ['judul' => 'Daftar Order', 'q' => $q, 'st' => $st, 'dari' => $dari, 'sampai' => $sampai,
            'rows' => (new Order($this->db))->cari($q, $st, $dari, $sampai)]);
    }

    public function detail() {
        require_login();
        $no = $_GET['no'] ?? $_POST['no'] ?? '';
        $order = new Order($this->db); $pembayaran = new Pembayaran($this->db); $antar = new AntarJemput($this->db);
        $o = $order->find($no);
        if (!$o) { http_response_code(404); exit('Order tidak ditemukan.'); }
        $dibayar = $pembayaran->totalDibayar($no); $sisa = $o['total'] - $dibayar;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $aksi = $_POST['aksi'] ?? '';
            if ($aksi === 'bayar') $this->bayar($no, $sisa);
            elseif ($aksi === 'antar') {
                $al = trim($_POST['alamat']); $jd = str_replace('T', ' ', $_POST['jadwal'] ?? '');
                if ($al === '' || $jd === '') flash('Alamat dan jadwal wajib diisi.');
                else { $antar->tambah($no, (int)$_POST['id_pengguna'], $al, $jd); flash('Antar jemput dicatat.'); }
            }
            redirect('order/detail&no=' . urlencode($no));
        }

        $det = $order->detail($no);
        $link = link_tracking($o['token_tracking']);
        $baris = '';
        foreach ($det as $d) $baris .= '- ' . $d['nama_layanan'] . ' ' . $d['paket_ukuran'] . ' ' . (float)$d['jumlah'] . ($d['kategori'] === 'Kiloan' ? ' Kg' : '') . ' x ' . rupiah($d['harga_satuan']) . ' = ' . rupiah($d['subtotal']) . "\n";
        $pesanNota = "Halo {$o['nama']}, ini nota dari Laundry Salma.\nNo. Order: $no\nTanggal terima: " . tgl($o['tgl_terima']) . "\n$baris" . "Total: " . rupiah($o['total']) . "\nEstimasi selesai: " . tgl($o['tgl_estimasi']) . "\nPantau status cucian: $link";
        $pesanSelesai = "Halo {$o['nama']}, cucian Anda (No. Order $no) di Laundry Salma sudah selesai. Silakan diambil atau tunggu pengantaran.\nStatus: $link";

        view('order/detail', ['judul' => 'Order ' . $no, 'no' => $no, 'o' => $o, 'dibayar' => $dibayar, 'sisa' => $sisa, 'det' => $det,
            'bay' => $pembayaran->untukOrder($no), 'aj' => $antar->untukOrder($no), 'staf' => (new Pengguna($this->db))->staf(),
            'link' => $link, 'pesanNota' => $pesanNota, 'pesanSelesai' => $pesanSelesai, 'punyaHp' => wa_nomor($o['no_hp']) !== '']);
    }

    private function bayar($no, $sisa) {
        $nom = (int)$_POST['nominal']; $metode = $_POST['metode'] === 'Transfer' ? 'Transfer' : 'Cash'; $file = null; $err = '';
        if ($nom <= 0) $err = 'Nominal harus lebih dari 0.';
        elseif ($nom > $sisa) $err = 'Nominal melebihi sisa tagihan (' . rupiah($sisa) . ').';
        elseif ($metode === 'Transfer' && (empty($_FILES['bukti']['name']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK)) $err = 'Foto bukti transfer wajib diunggah.';
        if (!$err && !empty($_FILES['bukti']['name'])) {
            $f = $_FILES['bukti']; $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
            if (!$ext || $f['size'] > 2 * 1024 * 1024) $err = 'Bukti harus berupa JPG atau PNG, maksimal 2 MB.';
            else { $file = $no . '_' . bin2hex(random_bytes(4)) . '.' . $ext; move_uploaded_file($f['tmp_name'], ROOT . '/uploads/bukti/' . $file); }
        }
        if ($err) flash($err);
        else { (new Pembayaran($this->db))->tambah($no, user()['id'], $_POST['tgl_bayar'] ?: date('Y-m-d'), $metode, $nom, $file); flash('Pembayaran dicatat.'); }
    }

    public function status() {
        require_login();
        $no = $_POST['no'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['status'] ?? '', STATUS_LIST, true)) {
            (new Order($this->db))->ubahStatus($no, $_POST['status']);
            flash('Status ' . $no . ' menjadi ' . $_POST['status'] . '.');
        }
        // tujuan balik hanya dua pilihan ini, supaya tidak bisa diarahkan ke situs lain
        redirect(($_POST['kembali'] ?? '') === 'order/detail' ? 'order/detail&no=' . urlencode($no) : 'order/daftar');
    }
}
