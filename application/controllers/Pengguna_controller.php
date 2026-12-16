<?php
class Pengguna_controller extends Controller {
    public function hapus() {
        require_owner();
        if ((int)($_POST['id'] ?? 0) === (int)user()['id']) flash('Tidak bisa menghapus akun yang sedang dipakai.', 'err');
        else $this->prosesHapus(fn($id) => (new Pengguna_model($this->db))->hapus($id), 'Pengguna dihapus.', 'Pengguna tidak bisa dihapus karena sudah punya catatan transaksi.');
        redirect('pengguna');
    }

    public function index() {
        require_owner();
        $pengguna = new Pengguna_model($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $aksi = $_POST['aksi'] ?? '';
            if ($aksi === 'tambah') {
                $nama = trim($_POST['nama']); $un = trim($_POST['username']); $pw = $_POST['password'];
                if ($nama==='' || $un==='' || strlen($pw) < 8) flash('Isi semua kolom. Password minimal 8 karakter.', 'err');
                elseif (terlalu_panjang([[$nama, 100], [$un, 50]])) flash('Isian terlalu panjang.', 'err');
                elseif ($pengguna->usernameAda($un)) flash('Username sudah dipakai.', 'err');
                else { $pengguna->tambah($nama, $un, $pw, $_POST['peran'] === 'Pemilik' ? 'Pemilik' : 'Karyawan'); flash('Pengguna ditambahkan.'); }
            } elseif ($aksi === 'password') {
                if (strlen($_POST['password']) < 8) flash('Password minimal 8 karakter.', 'err');
                else {
                    $hash = $pengguna->gantiPassword((int)$_POST['id'], $_POST['password']);
                    if ((int)$_POST['id'] === (int)user()['id']) $_SESSION['user']['sidik'] = sidik($hash); // sesi sendiri tetap masuk
                    flash('Password diganti.');
                }
            }
            redirect('pengguna');
        }
        $this->view('pengguna/index', ['judul' => 'Pengguna', 'rows' => $pengguna->semua()]);
    }
}
