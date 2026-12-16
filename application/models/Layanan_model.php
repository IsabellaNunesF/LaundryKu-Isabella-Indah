<?php
class Layanan_model extends Model {
    public function semua() { return $this->query("SELECT * FROM layanan ORDER BY kategori, nama_layanan, harga_min")->fetchAll(); }
    public function ambilTarif($id) { return $this->find($id); } // nama dipakai di sequence diagram
    public function find($id) { return $this->query("SELECT * FROM layanan WHERE id_layanan=?", [$id])->fetch(); }
    public function tambah(array $d) { $this->sisip('layanan', 'id_layanan', 'KL', array_combine(['kategori', 'nama_layanan', 'paket_ukuran', 'harga_min', 'harga_max', 'lama_pengerjaan'], $d)); }
    public function hapus($id) { $this->query("DELETE FROM layanan WHERE id_layanan=?", [$id]); }
    public function ubah($id, array $d) { $this->query("UPDATE layanan SET kategori=?,nama_layanan=?,paket_ukuran=?,harga_min=?,harga_max=?,lama_pengerjaan=? WHERE id_layanan=?", [...$d, $id]); }
}
