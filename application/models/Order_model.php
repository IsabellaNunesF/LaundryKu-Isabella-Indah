<?php
class Order_model extends Model {
    public function jumlahPerStatus() { return $this->query("SELECT status, COUNT(*) n FROM `order` GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR); }
    public function jumlahDiterima($tgl) { return $this->query("SELECT COUNT(*) FROM `order` WHERE tgl_terima = ?", [$tgl])->fetchColumn(); }
    public function sedangDikerjakan() {
        return $this->query("SELECT o.no_order, p.nama, o.tgl_estimasi, o.status FROM `order` o JOIN pelanggan p ON p.id_pelanggan=o.id_pelanggan WHERE o.status IN ('Diterima','Diproses') ORDER BY o.tgl_estimasi LIMIT 10")->fetchAll();
    }
    public function cari($q, $st, $dari, $sampai) {
        $w = ['1=1']; $p = [];
        if ($q !== '') { $w[] = '(o.no_order LIKE ? OR pl.nama LIKE ?)'; $p[] = "%$q%"; $p[] = "%$q%"; }
        if (in_array($st, STATUS_LIST, true)) { $w[] = 'o.status = ?'; $p[] = $st; }
        if ($dari !== '') { $w[] = 'o.tgl_terima >= ?'; $p[] = $dari; }
        if ($sampai !== '') { $w[] = 'o.tgl_terima <= ?'; $p[] = $sampai; }
        return $this->query("SELECT o.*, pl.nama, (SELECT COALESCE(SUM(nominal),0) FROM pembayaran b WHERE b.no_order=o.no_order) AS dibayar
  FROM `order` o JOIN pelanggan pl ON pl.id_pelanggan=o.id_pelanggan WHERE " . implode(' AND ', $w) . " ORDER BY o.tgl_terima DESC, LENGTH(o.no_order) DESC, o.no_order DESC LIMIT 200", $p)->fetchAll();
    }
    public function find($no) {
        return $this->query("SELECT o.*, pl.nama, pl.no_hp, pl.alamat AS alamat_pel, pg.nama AS petugas FROM `order` o
  JOIN pelanggan pl ON pl.id_pelanggan=o.id_pelanggan JOIN pengguna pg ON pg.id_pengguna=o.id_pengguna WHERE o.no_order=?", [$no])->fetch();
    }
    public function findByToken($t) {
        return $this->query("SELECT o.no_order, o.tgl_terima, o.tgl_estimasi, o.status, pl.nama FROM `order` o JOIN pelanggan pl ON pl.id_pelanggan=o.id_pelanggan WHERE o.token_tracking=?", [$t])->fetch();
    }
    public function detail($no) {
        return $this->query("SELECT d.*, l.nama_layanan, l.paket_ukuran, l.kategori FROM detail_order d JOIN layanan l ON l.id_layanan=d.id_layanan WHERE d.no_order=? ORDER BY LENGTH(d.id_detail), d.id_detail", [$no])->fetchAll();
    }
    // $baris: [id_layanan, jumlah, harga, subtotal, keterangan]
    public function simpan($idPel, $idUser, $tglEstimasi, $total, array $baris) {
        // Kunci supaya dua order yang disimpan bersamaan tidak mendapat nomor yang sama.
        if ($this->query("SELECT GET_LOCK('laundryku_no_order', 10)")->fetchColumn() != 1) throw new RuntimeException('Gagal mengunci nomor order.');
        try {
            $this->db->beginTransaction();
            $no = $this->buatNoOrder();
            $token = $this->buatToken();
            $this->query("INSERT INTO `order` (no_order,id_pelanggan,id_pengguna,tgl_terima,tgl_estimasi,status,total,token_tracking) VALUES (?,?,?,?,?,?,?,?)",
                [$no, $idPel, $idUser, date('Y-m-d'), $tglEstimasi, 'Diterima', $total, $token]);
            $ins = $this->db->prepare("INSERT INTO detail_order (id_detail,no_order,id_layanan,jumlah,harga_satuan,subtotal,keterangan) VALUES (?,?,?,?,?,?,?)");
            // detail hanya dibuat di sini, di dalam kunci nomor order
            $urut = (int)substr($this->idBaru('detail_order', 'id_detail', 'DODR'), 4);
            foreach ($baris as $b) $ins->execute([kode('DODR', $urut++), $no, $b[0], $b[1], $b[2], $b[3], $b[4]]);
            $this->db->commit();
            return $no;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        } finally {
            $this->query("SELECT RELEASE_LOCK('laundryku_no_order')");
        }
    }
    // Dipanggil di dalam kunci milik simpan().
    private function buatNoOrder() { return $this->idBaru('`order`', 'no_order', 'ODR'); }
    private function buatToken() { return bin2hex(random_bytes(8)); }
    // Order yang punya pembayaran ditolak foreign key, lalu seluruh penghapusan dibatalkan.
    public function hapus($no) {
        $this->db->beginTransaction();
        try {
            foreach (['detail_order', 'antar_jemput', '`order`'] as $tabel) $this->query("DELETE FROM $tabel WHERE no_order=?", [$no]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function ubahStatus($no, $status) { $this->query("UPDATE `order` SET status=? WHERE no_order=?", [$status, $no]); }
    // [jumlah order, total nilai]
    public function rekap($dari, $sampai) { return $this->query("SELECT COUNT(*), COALESCE(SUM(total),0) FROM `order` WHERE tgl_terima BETWEEN ? AND ?", [$dari, $sampai])->fetch(PDO::FETCH_NUM); }
    public function totalKiloan($dari, $sampai) {
        return (float)$this->query("SELECT COALESCE(SUM(d.jumlah),0) FROM detail_order d JOIN `order` o ON o.no_order=d.no_order JOIN layanan l ON l.id_layanan=d.id_layanan WHERE l.kategori='Kiloan' AND o.tgl_terima BETWEEN ? AND ?", [$dari, $sampai])->fetchColumn();
    }
}
