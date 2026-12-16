<?php
class Layanan_controller extends Controller {
    public function hapus() {
        $this->prosesHapus(fn($id) => (new Layanan_model($this->db))->hapus($id), 'Layanan dihapus.', 'Layanan tidak bisa dihapus karena sudah dipakai pada order.');
        redirect('layanan');
    }

    public function index() {
        require_owner();
        $layanan = new Layanan_model($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = [trim($_POST['kategori']), trim($_POST['nama_layanan']), trim($_POST['paket_ukuran']),
                  (int)$_POST['harga_min'], (int)($_POST['harga_max'] !== '' ? $_POST['harga_max'] : $_POST['harga_min']), (int)$_POST['lama_pengerjaan']];
            $id = (string)($_POST['id'] ?? '');
            if ($d[0]==='' || $d[1]==='' || $d[2]==='' || $d[3] <= 0 || $d[4] < $d[3] || $d[5] <= 0) { flash('Data tidak lengkap atau tidak valid.', 'err'); }
            elseif (terlalu_panjang([[$d[0], 30], [$d[1], 50], [$d[2], 30]])) { flash('Isian terlalu panjang.', 'err'); }
            elseif ($id) { $layanan->ubah($id, $d); flash('Tarif diubah.'); }
            else { $layanan->tambah($d); flash('Layanan ditambahkan.'); }
            redirect('layanan');
        }
        $this->view('layanan/index', ['judul' => 'Layanan dan Tarif',
            'edit' => !empty($_GET['edit']) ? $layanan->find((string)$_GET['edit']) : null,
            'rows' => $layanan->semua()]);
    }
}
