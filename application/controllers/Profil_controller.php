<?php
class Profil_controller extends Controller {
    // Halaman publik (profil.php).
    public function index() {
        header('X-Robots-Tag: noindex');
        $this->view('profil/index', ['pengembang' => $this->pengembang()]);
    }

    // Dari sidebar: tampil di dalam aplikasi, menu samping tetap ada.
    public function dalam() {
        require_login();
        $this->view('profil/dalam', ['judul' => 'Profil Pengembang', 'pengembang' => $this->pengembang()]);
    }

    private function pengembang() {
        return [
            ['nama' => 'Isabella Nunes Fernandes', 'nim' => '2522500038', 'foto' => 'assets/dev/isabella.jpg'],
            ['nama' => 'Indah Permata Sriningsih', 'nim' => '2522500041', 'foto' => 'assets/dev/indah.jpg'],
        ];
    }
}
