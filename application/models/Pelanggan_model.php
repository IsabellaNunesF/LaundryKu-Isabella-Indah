<?php
class Pelanggan_model extends Model {
    public function pilihan() { return $this->query("SELECT id_pelanggan, nama, no_hp, alamat FROM pelanggan ORDER BY nama")->fetchAll(); }
    public function cari($q) { return $this->query("SELECT * FROM pelanggan WHERE nama LIKE ? OR no_hp LIKE ? ORDER BY nama", ["%$q%", "%$q%"])->fetchAll(); }
    public function find($id) { return $this->query("SELECT * FROM pelanggan WHERE id_pelanggan=?", [$id])->fetch(); }
    public function tambah($nama, $hp, $alamat) { $this->sisip('pelanggan', 'id_pelanggan', 'PLG', ['nama' => $nama, 'no_hp' => $hp, 'alamat' => $alamat]); }
    public function hapus($id) { $this->query("DELETE FROM pelanggan WHERE id_pelanggan=?", [$id]); }
    public function ubah($id, $nama, $hp, $alamat) { $this->query("UPDATE pelanggan SET nama=?, no_hp=?, alamat=? WHERE id_pelanggan=?", [$nama, $hp, $alamat, $id]); }
}
