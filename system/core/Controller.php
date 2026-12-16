<?php
class Controller {
    protected $db;
    public function __construct(PDO $db) { $this->db = $db; }

    // Hapus data: khusus pemilik dan hanya lewat POST. Foreign key menolak data yang masih dipakai.
    protected function prosesHapus(callable $hapus, $berhasil, $gagal) {
        require_owner();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method Not Allowed'); }
        try {
            $hapus((int)($_POST['id'] ?? 0)); // order memakai nomor teks, diambil sendiri oleh pemanggil
            flash($berhasil);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            flash($gagal, 'err');
            return false;
        }
    }

    // Tampilkan view. Kalau $judul diisi, view dibungkus header dan footer.
    protected function view($__view, array $__data = []) {
        extract($__data);
        if (isset($judul)) require APPPATH . 'views/templates/header.php';
        require APPPATH . 'views/' . $__view . '.php';
        if (isset($judul)) require APPPATH . 'views/templates/footer.php';
    }
}
