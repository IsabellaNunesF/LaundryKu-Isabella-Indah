<?php
class AntarJemput_model extends Model {
    public function terbaru() {
        return $this->query("SELECT a.*, p.nama petugas, pl.nama pelanggan, o.tgl_estimasi, o.status FROM antar_jemput a JOIN pengguna p ON p.id_pengguna=a.id_pengguna
  JOIN `order` o ON o.no_order=a.no_order JOIN pelanggan pl ON pl.id_pelanggan=o.id_pelanggan ORDER BY COALESCE(a.jadwal_jemput, a.jadwal_antar) DESC LIMIT 200")->fetchAll();
    }
    public function untukOrder($no) { return $this->query("SELECT a.*, p.nama petugas FROM antar_jemput a JOIN pengguna p ON p.id_pengguna=a.id_pengguna WHERE a.no_order=? ORDER BY COALESCE(a.jadwal_jemput, a.jadwal_antar)", [$no])->fetchAll(); }
    public function tambah($no, array $d) { $this->sisip('antar_jemput', 'id_aj', 'AJ', ['no_order' => $no] + $d); }
}
