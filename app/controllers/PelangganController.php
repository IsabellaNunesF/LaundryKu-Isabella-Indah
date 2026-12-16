<?php
class PelangganController extends Controller {
    public function index() {
        require_login();
        $pelanggan = new Pelanggan($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? ''); $hp = trim($_POST['no_hp'] ?? ''); $alamat = trim($_POST['alamat'] ?? '');
            $id = (int)($_POST['id'] ?? 0);
            if ($nama === '') { flash('Nama wajib diisi.'); }
            elseif ($id) { $pelanggan->ubah($id, $nama, $hp, $alamat); flash('Data pelanggan diubah.'); }
            else { $pelanggan->tambah($nama, $hp, $alamat); flash('Pelanggan ditambahkan.'); }
            redirect(!empty($_POST['kembali']) ? 'order/baru' : 'pelanggan');
        }
        $q = trim($_GET['q'] ?? '');
        view('pelanggan', ['judul' => 'Pelanggan', 'q' => $q,
            'edit' => !empty($_GET['edit']) ? $pelanggan->find((int)$_GET['edit']) : null,
            'rows' => $pelanggan->cari($q)]);
    }
}
