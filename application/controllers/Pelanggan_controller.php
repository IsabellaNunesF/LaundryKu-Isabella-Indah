<?php
class Pelanggan_controller extends Controller {
    public function hapus() {
        $this->prosesHapus(fn($id) => (new Pelanggan_model($this->db))->hapus($id), 'Pelanggan dihapus.', 'Pelanggan tidak bisa dihapus karena sudah punya order.');
        redirect('pelanggan');
    }

    public function index() {
        require_login();
        $pelanggan = new Pelanggan_model($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? ''); $hp = trim($_POST['no_hp'] ?? ''); $alamat = trim($_POST['alamat'] ?? '');
            $id = (string)($_POST['id'] ?? '');
            if ($nama === '') { flash('Nama wajib diisi.', 'err'); }
            elseif (terlalu_panjang([[$nama, 100], [$hp, 20], [$alamat, 255]])) { flash('Isian terlalu panjang.', 'err'); }
            elseif ($hp !== '' && !preg_match('/\A[0-9+(). -]+\z/', $hp)) { flash('Nomor WhatsApp hanya boleh berisi angka.', 'err'); }
            elseif ($id) { $pelanggan->ubah($id, $nama, $hp, $alamat); flash('Data pelanggan diubah.'); }
            else { $pelanggan->tambah($nama, $hp, $alamat); flash('Pelanggan ditambahkan.'); }
            redirect(!empty($_POST['kembali']) ? 'order/tambah' : 'pelanggan');
        }
        $q = trim($_GET['q'] ?? '');
        $this->view('pelanggan/index', ['judul' => 'Pelanggan', 'q' => $q,
            'edit' => !empty($_GET['edit']) ? $pelanggan->find((string)$_GET['edit']) : null,
            'rows' => $pelanggan->cari($q)]);
    }
}
