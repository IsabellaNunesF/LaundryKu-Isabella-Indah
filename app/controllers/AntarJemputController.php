<?php
class AntarJemputController extends Controller {
    public function index() {
        require_login();
        view('antar_jemput', ['judul' => 'Antar Jemput', 'rows' => (new AntarJemput($this->db))->terbaru()]);
    }
}
