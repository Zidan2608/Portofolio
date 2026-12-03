<?php
require_once 'midtrans/Midtrans.php';
include "config/koneksi.php";

// CONFIG
\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;
\Midtrans\Config::$isProduction = MIDTRANS_IS_PRODUCTION;

// AMBIL NOTIFIKASI
$notif = new \Midtrans\Notification();

$transaction = $notif->transaction_status;
$order_id = $notif->order_id;
$payment_type = $notif->payment_type;

// AMBIL ID DARI ORDER_ID (ORDER-1 → 1)
$id = str_replace('ORDER-', '', $order_id);

// CEK STATUS
if ($transaction == 'settlement') {

    $conn->query("UPDATE transaksi SET 
    status_pembayaran='Lunas',
    metode_pembayaran='$payment_type'
    WHERE id='$id'");

} elseif ($transaction == 'pending') {

    $conn->query("UPDATE transaksi SET 
    status_pembayaran='Pending'
    WHERE id='$id'");

} elseif ($transaction == 'expire' || $transaction == 'cancel') {

    $conn->query("UPDATE transaksi SET 
    status_pembayaran='Gagal'
    WHERE id='$id'");
}
?>