<?php
class Auth extends Controller {
    public function login() {
        if (user()) redirect();
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $u = (new Pengguna_model($this->db))->cariUsername(trim($_POST['username'] ?? ''));
            if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $u['id_pengguna'], 'nama' => $u['nama'], 'peran' => $u['peran']];
                $_SESSION['wajib_ganti'] = in_array($_POST['password'], PASSWORD_BAWAAN, true);
                redirect();
            }
            $err = 'Username atau password salah.';
        }
        $this->view('auth/login', ['err' => $err]);
    }
    public function gantiPassword() {
        require_login();
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $baru = (string)($_POST['password'] ?? '');
            if (strlen($baru) < 8) $err = 'Password minimal 8 karakter.';
            elseif (in_array($baru, PASSWORD_BAWAAN, true)) $err = 'Jangan memakai password bawaan.';
            elseif ($baru !== ($_POST['ulang'] ?? '')) $err = 'Ulangi password tidak sama.';
            else {
                (new Pengguna_model($this->db))->gantiPassword(user()['id'], $baru);
                unset($_SESSION['wajib_ganti']);
                flash('Password diganti.');
                redirect();
            }
        }
        $this->view('auth/ganti_password', ['judul' => 'Ganti Password', 'err' => $err, 'wajib' => !empty($_SESSION['wajib_ganti'])]);
    }
    public function logout() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method Not Allowed'); }
        $_SESSION = [];
        $c = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $c['path'], $c['domain'], $c['secure'], $c['httponly']);
        session_destroy();
        redirect('auth/login');
    }
}
