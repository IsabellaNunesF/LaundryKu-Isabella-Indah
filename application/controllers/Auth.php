<?php
class Auth extends Controller {
    public function login() {
        if (user()) redirect();
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $u = (new Pengguna_model($this->db))->cariUsername(trim($_POST['username'] ?? ''));
            // Jeda 5 menit setelah 5 kali salah. Dicatat di file server, karena cookie bisa dibuang penebak.
            $kunci = ($u ? $u['id_pengguna'] : 'x' . trim($_POST['username'] ?? '')) . '|' . ($_SERVER['REMOTE_ADDR'] ?? '');
            $catat = fopen(sys_get_temp_dir() . '/laundryku_login_' . md5(APPPATH . $kunci), 'c+');
            flock($catat, LOCK_EX); // percobaan serentak antre, tidak bisa melewati batas
            [$salah, $kapan] = array_map('intval', explode(' ', stream_get_contents($catat) . ' 0'));
            if (time() - $kapan >= 300) $salah = 0;
            if ($salah >= 5) $err = 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.';
            elseif ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
                ftruncate($catat, 0); fclose($catat);
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $u['id_pengguna'], 'nama' => $u['nama'], 'peran' => $u['peran'], 'sidik' => sidik($u['password'])];
                $_SESSION['wajib_ganti'] = in_array($_POST['password'], PASSWORD_BAWAAN, true);
                redirect();
            }
            else {
                ftruncate($catat, 0); rewind($catat); fwrite($catat, ($salah + 1) . ' ' . time());
                $err = 'Username atau password salah.';
            }
            fclose($catat);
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
                $_SESSION['user']['sidik'] = sidik((new Pengguna_model($this->db))->gantiPassword(user()['id'], $baru));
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
