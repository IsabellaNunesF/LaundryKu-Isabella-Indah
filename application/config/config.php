<?php
// Alamat dasar dihitung dari letak index.php, jadi jalan di /laundryku/ maupun di laundryku.test.
$config = [];
$config['base_url'] = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
$config['index_page'] = ''; // isi 'index.php' kalau mod_rewrite tidak aktif
