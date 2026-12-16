<?php
// Tes alur order, pembayaran, dan status. Jalankan: php tests/alur_test.php (MySQL Laragon harus hidup).
// Memakai salinan aplikasi dan database sementara "laundryku_test", jadi data asli tidak disentuh.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }

$akar = dirname(__DIR__);
$salin = sys_get_temp_dir() . '/laundryku_test_' . getmypid();
$port = 8899;
$db = new PDO('mysql:host=127.0.0.1;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

function salin($dari, $ke) {
    if (is_file($dari)) { copy($dari, $ke); return; }
    @mkdir($ke, 0777, true);
    foreach (array_diff(scandir($dari), ['.', '..']) as $n) salin("$dari/$n", "$ke/$n");
}
function buang($p) {
    if (is_file($p)) { @unlink($p); return; }
    if (!is_dir($p)) return;
    foreach (array_diff(scandir($p), ['.', '..']) as $n) buang("$p/$n");
    @rmdir($p);
}
function cek($benar, $apa) {
    global $gagal;
    echo ($benar ? 'ok    ' : 'GAGAL ') . $apa . "\n";
    if (!$benar) $gagal++;
}

// Satu "browser": menyimpan cookie sesi dan token CSRF.
class Klien {
    private $c; public $kode, $isi;
    public function __construct() { $this->c = curl_init(); curl_setopt_array($this->c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => '', CURLOPT_FOLLOWLOCATION => true]); }
    public function buka($url, $post = null) {
        global $port;
        curl_setopt($this->c, CURLOPT_URL, "http://127.0.0.1:$port/index.php/$url");
        if ($post === null) curl_setopt($this->c, CURLOPT_HTTPGET, true);
        else {
            $ada = false; foreach ($post as $v) if ($v instanceof CURLFile) $ada = true;
            curl_setopt($this->c, CURLOPT_POSTFIELDS, $ada ? $post : http_build_query($post));
        }
        $this->isi = curl_exec($this->c); $this->kode = curl_getinfo($this->c, CURLINFO_HTTP_CODE);
        return $this->isi;
    }
    public function kirim($url, array $data, $halaman = null) {
        preg_match('/name="csrf" value="([0-9a-f]+)"/', $this->buka($halaman ?? $url), $m);
        return $this->buka($url, $data + ['csrf' => $m[1] ?? '']);
    }
    public function masuk($nama, $pw) {
        $this->kirim('auth/login', ['username' => $nama, 'password' => $pw]);
        if (strpos($this->isi, 'name="ulang"')) $this->kirim('auth/ganti-password', ['password' => $pw . '-baru', 'ulang' => $pw . '-baru']);
    }
}

// Siapkan salinan aplikasi dan database kosong.
foreach (['application', 'system', 'database'] as $d) salin("$akar/$d", "$salin/$d");
@unlink("$salin/application/catatan_status.log");
salin("$akar/index.php", "$salin/index.php");
@mkdir("$salin/uploads/bukti", 0777, true);
file_put_contents("$salin/application/config/database.php", str_replace("'laundryku'", "'laundryku_test'", file_get_contents("$akar/application/config/database.example.php")));
$db->exec('DROP DATABASE IF EXISTS laundryku_test');
foreach (explode(";\n", str_replace("\r", '', preg_replace('/\blaundryku\b(?=[ ;])/', 'laundryku_test', file_get_contents("$akar/database/laundryku.sql")))) as $q)
    if (trim(preg_replace('/^--.*$/m', '', $q)) !== '') $db->exec($q);
$db->exec('USE laundryku_test');

$server = proc_open([PHP_BINARY, '-S', "127.0.0.1:$port", '-t', $salin], [1 => ['file', "$salin/server.log", 'w'], 2 => ['file', "$salin/server.log", 'a']], $pipa);
for ($i = 0; $i < 50 && !@fsockopen('127.0.0.1', $port); $i++) usleep(100000);
$gagal = 0;
$satu = fn($sql) => $db->query($sql)->fetchColumn();

try {
    $pemilik = new Klien; $pemilik->masuk('pemilik', 'pemilik123');
    $karyawan = new Klien; $karyawan->masuk('karyawan1', 'karyawan123');
    date_default_timezone_set('Asia/Jakarta');
    $hari = date('Y-m-d');

    $karyawan->kirim('pelanggan', ['nama' => 'Uji', 'no_hp' => '081200000000', 'alamat' => 'Jalan Uji']);
    $idPel = $satu('SELECT id_pelanggan FROM pelanggan');
    $karyawan->kirim('order/tambah', ['id_pelanggan' => $idPel, 'id_layanan' => ['KL001'], 'jumlah' => ['2.35'], 'harga' => [7000], 'ket' => ['']]);
    $no = $satu('SELECT no_order FROM `order`');
    cek($no === 'ODR001', 'order tersimpan dengan nomor ODR001');
    cek($idPel === 'PLG001' && strpos($karyawan->buka('pelanggan'), 'PLG001') !== false, 'kode pelanggan PLG001');
    cek($satu('SELECT id_detail FROM detail_order') === 'DODR001', 'kode detail order DODR001');
    cek($satu('SELECT tgl_terima FROM `order`') === $hari, 'tanggal terima memakai WIB');
    cek((float)$satu('SELECT jumlah FROM detail_order') === 2.35 && (int)$satu('SELECT total FROM `order`') === 16450, 'berat 2,35 kg: subtotal cocok');

    $karyawan->kirim('order/status', ['no' => $no, 'status' => 'Diambil'], "order/detail/$no");
    cek($satu('SELECT status FROM `order`') === 'Diterima', 'belum lunas tidak bisa Diambil');

    $karyawan->kirim("order/detail/$no", ['aksi' => 'bayar', 'tgl_bayar' => $hari, 'metode' => 'Cash', 'nominal' => 999999]);
    cek((int)$satu('SELECT COUNT(*) FROM pembayaran') === 0, 'bayar melebihi tagihan ditolak');
    $karyawan->kirim("order/detail/$no", ['aksi' => 'bayar', 'tgl_bayar' => $hari, 'metode' => 'Cash', 'nominal' => 'Rp 16.450,00']);
    cek((int)$satu('SELECT SUM(nominal) FROM pembayaran') === 16450, 'pembayaran tercatat');
    $karyawan->kirim('order/status', ['no' => $no, 'status' => 'Diambil'], "order/detail/$no");
    cek($satu('SELECT status FROM `order`') === 'Diambil', 'lunas bisa Diambil');
    cek(strpos($karyawan->buka('order'), '>Selesai</span>') !== false, 'order yang sudah diambil ditandai selesai');

    cek($satu('SELECT id_bayar FROM pembayaran') === 'BYR001', 'kode pembayaran BYR001');
    $karyawan->kirim("order/detail/$no", ['aksi' => 'antar', 'pakai_antar' => 1, 'alamat' => 'Jalan Uji', 'jadwal_jemput' => $hari . 'T10:00', 'jadwal_antar' => '', 'id_pengguna' => 'US002']);
    cek($satu('SELECT id_aj FROM antar_jemput') === 'AJ001', 'kode antar jemput AJ001');
    cek($satu('SELECT jadwal_antar FROM antar_jemput') === null, 'jadwal antar boleh kosong');
    $aj = ['pakai_antar' => 1, 'alamat' => 'A', 'id_pengguna' => 'US002', 'id_pelanggan' => $idPel, 'id_layanan' => ['KL001'], 'jumlah' => ['1'], 'harga' => [7000], 'ket' => ['']];
    $karyawan->kirim('order/tambah', $aj + ['jadwal_jemput' => $hari . 'T10:00', 'jadwal_antar' => $hari . 'T09:00']);
    cek((int)$satu('SELECT COUNT(*) FROM `order`') === 1, 'antar sebelum jemput: order tidak tersimpan');
    $karyawan->kirim('order/tambah', $aj + ['jadwal_jemput' => $hari . 'T09:00', 'jadwal_antar' => $hari . 'T17:00']);
    cek($satu("SELECT CONCAT(no_order, ' ', HOUR(jadwal_jemput), ' ', HOUR(jadwal_antar)) FROM antar_jemput WHERE id_aj='AJ002'") === 'ODR002 9 17', 'order baru menyimpan jadwal jemput dan antar');
    $karyawan->kirim('pelanggan', ['nama' => 'Hapus', 'no_hp' => '', 'alamat' => '']);
    $pemilik->kirim('pelanggan/hapus', ['id' => 'PLG002'], 'pelanggan');
    cek((int)$satu('SELECT COUNT(*) FROM pelanggan') === 1, 'pemilik bisa menghapus pelanggan');
    $pemilik->kirim('pengguna', ['aksi' => 'tambah', 'nama' => 'Baru', 'username' => 'baru', 'password' => 'sandi-baru-1', 'peran' => 'Karyawan']);
    cek($satu("SELECT id_pengguna FROM pengguna WHERE username='baru'") === 'US003', 'kode pengguna US003');
    $pemilik->kirim('pengguna/hapus', ['id' => 'US003'], 'pengguna');
    cek((int)$satu('SELECT COUNT(*) FROM pengguna') === 2, 'pemilik bisa menghapus pengguna lain');
    $pemilik->kirim('layanan', ['kategori' => 'Sprei', 'nama_layanan' => 'Uji', 'paket_ukuran' => 'A', 'harga_min' => 1000, 'harga_max' => '', 'lama_pengerjaan' => 1]);
    cek($satu("SELECT id_layanan FROM layanan WHERE nama_layanan='Uji'") === 'KL018', 'kode layanan KL018');
    $idBayar = $satu('SELECT id_bayar FROM pembayaran');
    $karyawan->kirim("order/detail/$no", ['aksi' => 'batal_bayar', 'id_bayar' => $idBayar]);
    cek($karyawan->kode === 403 && (int)$satu('SELECT COUNT(*) FROM pembayaran') === 1, 'karyawan tidak bisa membatalkan pembayaran');
    $pemilik->kirim("order/detail/$no", ['aksi' => 'batal_bayar', 'id_bayar' => $idBayar]);
    cek((int)$satu('SELECT COUNT(*) FROM pembayaran') === 0, 'pemilik bisa membatalkan pembayaran');
    cek($satu('SELECT status FROM `order` WHERE no_order=\'ODR001\'') === 'Selesai', 'batal bayar mengembalikan status ke Selesai');
    cek(strpos((string)@file_get_contents("$salin/application/catatan_status.log"), 'dikembalikan dari Diambil ke Selesai') !== false, 'alasan perubahan status dicatat');
    cek(strpos($pemilik->buka('order'), '>Selesai</span>') === false, 'order belum lunas tidak ditandai selesai');
    $tebak = new Klien;
    for ($i = 0; $i < 5; $i++) $tebak->kirim('auth/login', ['username' => 'pemilik', 'password' => 'salah']);
    $tebak->kirim('auth/login', ['username' => 'pemilik', 'password' => 'pemilik123-baru']);
    cek(strpos($tebak->isi, 'Terlalu banyak percobaan') !== false, 'login dijeda setelah 5 kali salah');
    $bayar = fn($k, $tgl) => $k->kirim("order/detail/$no", ['aksi' => 'bayar', 'tgl_bayar' => $tgl, 'metode' => 'Cash', 'nominal' => 1000]);
    $jumlah = fn() => (int)$satu('SELECT COUNT(*) FROM pembayaran');
    $bayar($pemilik, date('Y-m-d', strtotime('+1 day')));
    cek($jumlah() === 0, 'tanggal bayar masa depan ditolak');
    $bayar($karyawan, date('Y-m-d', strtotime('-1 day')));
    cek($jumlah() === 0, 'karyawan tidak bisa mundur tanggal');
    $png = "$salin/bukti.png";
    file_put_contents($png, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    rmdir("$salin/uploads/bukti"); file_put_contents("$salin/uploads/bukti", ''); // folder diganti file supaya penyimpanan gagal
    $karyawan->kirim("order/detail/$no", ['aksi' => 'bayar', 'tgl_bayar' => $hari, 'metode' => 'Transfer', 'nominal' => 1000, 'bukti' => new CURLFile($png, 'image/png', 'bukti.png')]);
    cek($jumlah() === 0 && strpos($karyawan->isi, 'Foto gagal disimpan') !== false, 'gagal simpan foto tidak mencatat pembayaran');
    require_once "$akar/application/helpers/format_helper.php";
    cek(wa_nomor('081234') === '6281234' && wa_nomor('81234') === '6281234' && wa_nomor('+62 812-34') === '6281234', 'nomor WhatsApp diberi awalan 62');
    cek(angka_rupiah('Rp 150.000,00') === 150000 && angka_rupiah('150000') === 150000 && angka_rupiah('-5') === 0 && angka_rupiah('10,50') === 0, 'nominal berformat rupiah terbaca');
    $idK = $satu("SELECT id_pengguna FROM pengguna WHERE username='karyawan1'");
    $idP = $satu("SELECT id_pengguna FROM pengguna WHERE username='pemilik'");
    $pemilik->kirim('pengguna', ['aksi' => 'password', 'id' => $idK, 'password' => 'sandi-lain-123']);
    $karyawan->buka('order');
    cek(strpos($karyawan->isi, 'name="username"') !== false, 'ganti password mengeluarkan sesi lama');
    $pemilik->kirim('pengguna', ['aksi' => 'password', 'id' => $idP, 'password' => 'sandi-pemilik-123']);
    $pemilik->buka('pengguna');
    cek(strpos($pemilik->isi, 'name="username" value') === false && strpos($pemilik->isi, 'auth/logout') !== false, 'ganti password sendiri tetap masuk');
    require_once "$akar/application/models/Model.php";
    require_once "$akar/application/models/Pembayaran_model.php";
    $model = new Pembayaran_model($db);
    cek($model->tambah($no, $idP, $hari, 'Cash', 999999, null) === false && $model->tambah($no, $idP, $hari, 'Cash', 1000, null) === true, 'model menolak bayar melebihi sisa');
    $pemilik->buka("order/detail/$no");
    cek(strpos($pemilik->isi, 'hanya bisa dibuka di laptop ini') !== false, 'peringatan link localhost');
} finally {
    proc_terminate($server); proc_close($server);
    $db->exec('DROP DATABASE IF EXISTS laundryku_test');
    if ($gagal) echo file_get_contents("$salin/server.log");
    buang($salin);
}
echo $gagal ? "$gagal tes gagal\n" : "Semua tes lulus\n";
exit($gagal ? 1 : 0);
