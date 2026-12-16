<?php
class Home extends Controller {
    public function index() {
        require_login();
        $order = new Order_model($this->db);
        $this->view('home/index', [
            'judul' => 'Beranda',
            'per' => $order->jumlahPerStatus(),
            'hariIni' => $order->jumlahDiterima(date('Y-m-d')),
            'proses' => $order->sedangDikerjakan(),
        ]);
    }
}
