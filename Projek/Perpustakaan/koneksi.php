<?php
require_once __DIR__ . '/../env_loader.php';
portfolio_load_env(__DIR__);

$host = portfolio_env('PERPUS_DB_HOST', 'localhost');
$user = portfolio_env('PERPUS_DB_USER', 'root');
$pass = portfolio_env('PERPUS_DB_PASS', '');
$db   = portfolio_env('PERPUS_DB_NAME', 'db_perpustakaan');

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>