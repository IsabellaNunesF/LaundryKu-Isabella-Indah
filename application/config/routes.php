<?php
// URL => [Controller, method]. Hanya URL yang terdaftar di sini yang bisa dibuka.
$route['default_controller'] = ['Home', 'index'];
$route['auth/login']          = ['Auth', 'login'];
$route['auth/logout']         = ['Auth', 'logout'];
$route['auth/ganti-password'] = ['Auth', 'gantiPassword'];
$route['order']               = ['Order_controller', 'index'];
$route['order/tambah']        = ['Order_controller', 'tambah'];
$route['order/detail/(:any)'] = ['Order_controller', 'detail'];
$route['order/status']        = ['Order_controller', 'status'];
$route['pelanggan']           = ['Pelanggan_controller', 'index'];
$route['layanan']             = ['Layanan_controller', 'index'];
$route['antar-jemput']        = ['AntarJemput_controller', 'index'];
$route['laporan']             = ['Laporan_controller', 'index'];
$route['pengguna']            = ['Pengguna_controller', 'index'];
$route['bukti/(:any)']        = ['Bukti_controller', 'lihat'];
$route['lacak']               = ['Lacak_controller', 'index']; // dipakai oleh track.php
