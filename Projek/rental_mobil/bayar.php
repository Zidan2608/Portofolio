<?php
include "config/koneksi.php";

// MIDTRANS
require_once 'midtrans/Midtrans.php';

\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;
\Midtrans\Config::$clientKey = MIDTRANS_CLIENT_KEY;
\Midtrans\Config::$isProduction = MIDTRANS_IS_PRODUCTION;

// AMBIL DATA
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM transaksi WHERE id='$id'");
$t = $data->fetch_assoc();

// ======================
// MIDTRANS TOKEN
// ======================
$params = [
    'transaction_details' => [
        'order_id' => 'ORDER-' . $id,
        'gross_amount' => $t['total_harga'],
    ],
    'customer_details' => [
        'first_name' => "Customer",
        'phone' => "08123456789",
    ],
];

$snapToken = \Midtrans\Snap::getSnapToken($params);

// ======================
// UPLOAD BUKTI MANUAL
// ======================
if(isset($_POST['upload'])){

    $gambar = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    move_uploaded_file($tmp,"assets/img/".$gambar);

    $conn->query("UPDATE transaksi SET 
        bukti_transfer='$gambar',
        status_pembayaran='Menunggu Verifikasi'
        WHERE id='$id'
    ");

    echo "<script>
        alert('Bukti dikirim');
        window.location='invoice.php?id=$id';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-FY5Q8CBJWW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-FY5Q8CBJWW');
</script>
<title>Pembayaran</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
    <h2 class="logo">Rental Mobil</h2>
    <button class="hamburger" onclick="toggleNav()">
        <span></span><span></span><span></span>
    </button>
    <div class="nav-right" id="navRight">
        <a href="index.php">Home</a>
    </div>
</div>

<div class="container">

    <h1>Pembayaran</h1>

    <div class="container-sm">
        <p style="font-size:16px;margin-bottom:8px;">Total Pembayaran:</p>
        <p class="harga" style="font-size:28px;">Rp <?= number_format($t['total_harga']); ?></p>
    </div>

    <!-- MIDTRANS QRIS -->
    <div class="container-sm">
        <h3 style="margin-bottom:12px;">Bayar Otomatis</h3>
        <p style="color:#666;font-size:14px;margin-bottom:16px;">Pakai QRIS / E-Wallet (langsung terverifikasi)</p>

        <script src="https://app.sandbox.midtrans.com/snap/snap.js"
                data-client-key="<?= htmlspecialchars(MIDTRANS_CLIENT_KEY, ENT_QUOTES, 'UTF-8'); ?>"></script>

        <button id="pay-button" class="btn-submit" style="width:100%;">
            Bayar Sekarang
        </button>
    </div>

    <!-- TRANSFER MANUAL -->
    <div class="container-sm">
        <h3 style="margin-bottom:12px;">Transfer Manual</h3>

        <p style="color:#666;font-size:14px;margin-bottom:16px;">BCA - 123456789<br>a.n Rental Mobil</p>

        <form method="post" enctype="multipart/form-data" class="form-box">
            <label>Upload Bukti Transfer</label>
            <input type="file" name="bukti" required>

            <button class="btn-submit" name="upload">
                Kirim Bukti
            </button>
        </form>
    </div>

</div>

<script>
function toggleNav(){
    document.getElementById('navRight').classList.toggle('active');
}

document.getElementById('pay-button').onclick = function(){
    snap.pay('<?= $snapToken ?>');
};
</script>

</body>
</html>