<?php
class Lacak_controller extends Controller {
    public function index() {
        header('X-Robots-Tag: noindex'); header('Referrer-Policy: no-referrer');
        $t = $_GET['t'] ?? '';
        $order = new Order_model($this->db);
        $o = preg_match('/^[a-f0-9]{16}$/', $t) ? $order->findByToken($t) : null;
        if (!$o) http_response_code(404);
        $tahap = ['Diterima', 'Diproses', 'Selesai', 'Diambil / Diantar'];
        $idx = $o ? array_search(in_array($o['status'], ['Diambil', 'Diantar']) ? 'Diambil / Diantar' : $o['status'], $tahap) : -1;
        $this->view('lacak/index', ['o' => $o, 'tahap' => $tahap, 'idx' => $idx, 'det' => $o ? $order->detail($o['no_order']) : []]);
    }
}
