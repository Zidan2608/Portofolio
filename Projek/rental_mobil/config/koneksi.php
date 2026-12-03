<?php
require_once __DIR__ . '/../../env_loader.php';
portfolio_load_env(dirname(__DIR__));

$host = portfolio_env('RENTAL_DB_HOST', 'localhost');
$user = portfolio_env('RENTAL_DB_USER', 'root');
$pass = portfolio_env('RENTAL_DB_PASS', '');
$db   = portfolio_env('RENTAL_DB_NAME', 'rental_mobil');

if (!defined('MIDTRANS_SERVER_KEY')) {
    define('MIDTRANS_SERVER_KEY', portfolio_env('MIDTRANS_SERVER_KEY', ''));
}
if (!defined('MIDTRANS_CLIENT_KEY')) {
    define('MIDTRANS_CLIENT_KEY', portfolio_env('MIDTRANS_CLIENT_KEY', ''));
}
if (!defined('MIDTRANS_IS_PRODUCTION')) {
    define(
        'MIDTRANS_IS_PRODUCTION',
        filter_var(portfolio_env('MIDTRANS_IS_PRODUCTION', 'false'), FILTER_VALIDATE_BOOLEAN)
    );
}

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
