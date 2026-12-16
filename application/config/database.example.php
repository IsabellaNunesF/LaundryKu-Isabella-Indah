<?php
// Salin file ini menjadi database.php, lalu sesuaikan. database.php tidak ikut ke git.
// Pengaturan koneksi database (Laragon: user root, password kosong)
$DB_HOST = '127.0.0.1';
$DB_NAME = 'laundryku';
$DB_USER = 'root';
$DB_PASS = '';

// Isi kalau link tracking harus memakai alamat tertentu, misalnya IP laptop di WiFi.
// Contoh: 'http://192.168.1.5/laundryku'. Kosongkan untuk memakai alamat yang sedang dipakai.
$BASE_URL_TRACK = '';

$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
