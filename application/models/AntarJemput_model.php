<?php
class AntarJemput_model extends Model {
    public function terbaru() {
        return $this->query("SELECT a.*, p.nama petugas, pl.nama pelanggan FROM antar_jemput a JOIN pengguna p ON p.id_pengguna=a.id_pengguna
  JOIN `order` o ON o.no_order=a.no_order JOIN pelanggan pl ON pl.id_pelanggan=o.id_pelanggan ORDER BY a.jadwal DESC LIMIT 200")->fetchAll();
    }
    public function untukOrder($no) { return $this->query("SELECT a.*, p.nama petugas FROM antar_jemput a JOIN pengguna p ON p.id_pengguna=a.id_pengguna WHERE a.no_order=? ORDER BY a.jadwal", [$no])->fetchAll(); }
    public function tambah($no, $idUser, $alamat, $jadwal) { $this->sisip('antar_jemput', 'id_aj', 'AJ', ['no_order' => $no, 'id_pengguna' => $idUser, 'alamat' => $alamat, 'jadwal' => $jadwal]); }
}
