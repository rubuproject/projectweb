<?php
session_start();

// Ganti sesuai environment Anda
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'akademik');

// Fungsi bantu koneksi
function db_connect(){
    $k = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$k) {
        die('Koneksi gagal: ' . mysqli_connect_error());
    }
    return $k;
}

// Fungsi bantu untuk mengakses data user yang login
function get_user_session(){
    return isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
}
