<?php
class Pengguna_model extends Model {
    public function cariUsername($un) { return $this->query("SELECT * FROM pengguna WHERE username = ?", [$un])->fetch(); }
    public function usernameAda($un) { return (bool)$this->query("SELECT COUNT(*) FROM pengguna WHERE username=?", [$un])->fetchColumn(); }
    public function semua() { return $this->query("SELECT * FROM pengguna ORDER BY peran DESC, nama")->fetchAll(); }
    public function staf() { return $this->query("SELECT id_pengguna, nama FROM pengguna ORDER BY nama")->fetchAll(); }
    public function tambah($nama, $un, $pw, $peran) {
        $this->sisip('pengguna', 'id_pengguna', 'US', ['nama' => $nama, 'username' => $un, 'password' => password_hash($pw, PASSWORD_DEFAULT), 'peran' => $peran]);
    }
    public function hapus($id) { $this->query("DELETE FROM pengguna WHERE id_pengguna=?", [$id]); }
    public function gantiPassword($id, $pw) {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $this->query("UPDATE pengguna SET password=? WHERE id_pengguna=?", [$hash, $id]);
        return $hash;
    }
}
