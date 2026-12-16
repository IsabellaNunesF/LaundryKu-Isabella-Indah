<?php
class Pembayaran_model extends Model {
    public function totalDibayar($no) { return (int)$this->query("SELECT COALESCE(SUM(nominal),0) FROM pembayaran WHERE no_order=?", [$no])->fetchColumn(); }
    public function untukOrder($no) { return $this->query("SELECT b.*, p.nama petugas FROM pembayaran b JOIN pengguna p ON p.id_pengguna=b.id_pengguna WHERE b.no_order=? ORDER BY LENGTH(b.id_bayar), b.id_bayar", [$no])->fetchAll(); }
    public function periode($dari, $sampai) {
        return $this->query("SELECT b.*, o.total, pl.nama, p.nama petugas FROM pembayaran b JOIN `order` o ON o.no_order=b.no_order
  JOIN pelanggan pl ON pl.id_pelanggan=o.id_pelanggan JOIN pengguna p ON p.id_pengguna=b.id_pengguna WHERE b.tgl_bayar BETWEEN ? AND ? ORDER BY b.tgl_bayar, LENGTH(b.id_bayar), b.id_bayar", [$dari, $sampai])->fetchAll();
    }
    // Mengembalikan nama file bukti (bisa null), atau false kalau tidak ada di order ini.
    public function hapus($no, $id) {
        $file = $this->query("SELECT bukti_transfer FROM pembayaran WHERE id_bayar=? AND no_order=?", [$id, $no])->fetchColumn();
        if ($file !== false) $this->query("DELETE FROM pembayaran WHERE id_bayar=?", [$id]);
        return $file;
    }
    // Baris order dikunci, supaya dua pembayaran serentak tidak melebihi tagihan. false kalau melebihi sisa.
    public function tambah($no, $idUser, $tgl, $metode, $nominal, $file) {
        // dipegang sampai commit, supaya kode BYR tidak kembar antar order
        $this->query("SELECT GET_LOCK('laundryku_bayar', 10)");
        try {
        $this->db->beginTransaction();
        $total = (int)$this->query("SELECT total FROM `order` WHERE no_order=? FOR UPDATE", [$no])->fetchColumn();
        // FOR UPDATE: baca pembayaran terbaru, bukan salinan awal transaksi
        $dibayar = (int)$this->query("SELECT COALESCE(SUM(nominal),0) FROM pembayaran WHERE no_order=? FOR UPDATE", [$no])->fetchColumn();
        if ($nominal > $total - $dibayar) { $this->db->rollBack(); return false; }
        $this->sisip('pembayaran', 'id_bayar', 'BYR', ['no_order' => $no, 'id_pengguna' => $idUser, 'tgl_bayar' => $tgl, 'metode' => $metode, 'nominal' => $nominal, 'bukti_transfer' => $file]);
        $this->db->commit();
        return true;
        } finally {
            if ($this->db->inTransaction()) $this->db->rollBack();
            $this->query("SELECT RELEASE_LOCK('laundryku_bayar')");
        }
    }
}
