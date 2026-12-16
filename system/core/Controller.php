<?php
class Controller {
    protected $db;
    public function __construct(PDO $db) { $this->db = $db; }

    // Tampilkan view. Kalau $judul diisi, view dibungkus header dan footer.
    protected function view($__view, array $__data = []) {
        extract($__data);
        if (isset($judul)) require APPPATH . 'views/templates/header.php';
        require APPPATH . 'views/' . $__view . '.php';
        if (isset($judul)) require APPPATH . 'views/templates/footer.php';
    }
}
