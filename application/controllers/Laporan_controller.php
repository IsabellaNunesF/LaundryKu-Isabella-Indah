<?php
class Laporan_controller extends Controller {
    public function index() {
        require_owner();
        $jenis = ($_GET['jenis'] ?? 'harian') === 'bulanan' ? 'bulanan' : 'harian';
        $tg = $bln = '';
        if ($jenis === 'harian') { $tg = $_GET['tanggal'] ?? ''; if (!tanggal_valid($tg)) $tg = date('Y-m-d'); $dari = $sampai = $tg; $label = tgl($tg); }
        else { $bln = $_GET['bulan'] ?? ''; if (!tanggal_valid($bln, 'Y-m')) $bln = date('Y-m'); $dari = $bln . '-01'; $sampai = date('Y-m-t', strtotime($dari)); $label = date('m-Y', strtotime($dari)); }
        $rows = (new Pembayaran_model($this->db))->periode($dari, $sampai);
        $cash = $tf = 0; foreach ($rows as $r) { if ($r['metode'] === 'Cash') $cash += $r['nominal']; else $tf += $r['nominal']; }
        $order = new Order_model($this->db);
        [$jmlOrder, $nilaiOrder] = $order->rekap($dari, $sampai);
        $this->view('laporan/index', ['judul' => 'Laporan Transaksi', 'jenis' => $jenis, 'tg' => $tg, 'bln' => $bln, 'label' => $label,
            'rows' => $rows, 'cash' => $cash, 'tf' => $tf, 'jmlOrder' => $jmlOrder, 'nilaiOrder' => $nilaiOrder,
            'totKg' => $order->totalKiloan($dari, $sampai)]);
    }
}
