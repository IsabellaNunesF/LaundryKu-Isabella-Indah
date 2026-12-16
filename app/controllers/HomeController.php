<?php
class HomeController extends Controller {
    public function index() {
        require_login();
        $order = new Order($this->db);
        view('home', [
            'judul' => 'Beranda',
            'per' => $order->jumlahPerStatus(),
            'hariIni' => $order->jumlahDiterima(date('Y-m-d')),
            'proses' => $order->sedangDikerjakan(),
        ]);
    }
}
