<?php
class Bukti_controller extends Controller {
    // Foto bukti transfer hanya untuk pengguna yang sudah login.
    public function lihat($nama) {
        require_login();
        $file = FCPATH . 'uploads/bukti/' . $nama;
        // pola nama buatan aplikasi, sekaligus menolak ".." dan "/"
        if (!preg_match('/\A(?:LK-\d{6}-\d+|ODR\d+)_[a-f0-9]{8}\.(jpg|png)\z/', $nama, $m) || !is_file($file)) {
            http_response_code(404); exit('Berkas tidak ditemukan.');
        }
        header('Content-Type: ' . ($m[1] === 'png' ? 'image/png' : 'image/jpeg'));
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        readfile($file);
    }
}
