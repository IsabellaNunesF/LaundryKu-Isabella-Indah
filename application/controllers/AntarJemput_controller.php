<?php
class AntarJemput_controller extends Controller {
    public function index() {
        require_login();
        $this->view('antar_jemput/index', ['judul' => 'Antar Jemput', 'rows' => (new AntarJemput_model($this->db))->terbaru()]);
    }
}
