<?php
class AuthController extends Controller {
    public function login() {
        if (user()) redirect('home');
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $u = (new Pengguna($this->db))->cariUsername(trim($_POST['username'] ?? ''));
            if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $u['id_pengguna'], 'nama' => $u['nama'], 'peran' => $u['peran']];
                redirect('home');
            }
            $err = 'Username atau password salah.';
        }
        view('auth/login', ['err' => $err]);
    }
    public function logout() {
        $_SESSION = []; session_destroy();
        redirect('login');
    }
}
