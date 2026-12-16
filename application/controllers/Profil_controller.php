<?php
class Profil_controller extends Controller {
    public function index() {
        header('X-Robots-Tag: noindex');
        $pengembang = [
            ['nama' => 'Isabella Nunes Fernandes', 'nim' => '2522500038', 'foto' => 'assets/dev/isabella.jpg'],
            ['nama' => 'Indah Permata Sriningsih', 'nim' => '2522500049', 'foto' => 'assets/dev/indah.jpg'],
        ];
        $this->view('profil/index', ['pengembang' => $pengembang]);
    }
}
