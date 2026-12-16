<?php
class Pengguna_controller extends Controller {
    public function index() {
        require_owner();
        $pengguna = new Pengguna_model($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $aksi = $_POST['aksi'] ?? '';
            if ($aksi === 'tambah') {
                $nama = trim($_POST['nama']); $un = trim($_POST['username']); $pw = $_POST['password'];
                if ($nama==='' || $un==='' || strlen($pw) < 6) flash('Isi semua kolom. Password minimal 6 karakter.');
                elseif ($pengguna->usernameAda($un)) flash('Username sudah dipakai.');
                else { $pengguna->tambah($nama, $un, $pw, $_POST['peran'] === 'Pemilik' ? 'Pemilik' : 'Karyawan'); flash('Pengguna ditambahkan.'); }
            } elseif ($aksi === 'password') {
                if (strlen($_POST['password']) < 6) flash('Password minimal 6 karakter.');
                else { $pengguna->gantiPassword((int)$_POST['id'], $_POST['password']); flash('Password diganti.'); }
            }
            redirect('pengguna');
        }
        $this->view('pengguna/index', ['judul' => 'Pengguna', 'rows' => $pengguna->semua()]);
    }
}
