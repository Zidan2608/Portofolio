<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
include "config/koneksi.php";

/* CEK LOGIN */
if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit;
}

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM mobil WHERE id='$id'");
$m = $data->fetch_assoc();

if(isset($_POST['sewa'])){

    $id_user = $_SESSION['id_user'];
    $nama = $_SESSION['nama'];

    $tanggal = $_POST['tanggal'];
    $lama = $_POST['lama'];

    $total = $lama * $m['harga'];
    $kode_invoice = "INV-" . time();

    $tanggal_kembali = date('Y-m-d', strtotime($tanggal . " +$lama days"));

    $conn->query("INSERT INTO transaksi 
    (id_mobil, id_user, nama_penyewa, tanggal_sewa, lama_sewa, total_harga, status, status_pembayaran, bukti_transfer, kode_invoice, tanggal_kembali)
    VALUES
    ('$id','$id_user','$nama','$tanggal','$lama','$total','Disewa','Belum Bayar','','".$kode_invoice."','$tanggal_kembali')
    ");

    $last_id = $conn->insert_id;

    $conn->query("UPDATE mobil SET status='Disewa' WHERE id='$id'");

    echo "<script>
    alert('Mobil berhasil disewa');
    window.location='bayar.php?id=$last_id';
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
<title>Sewa Mobil</title>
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
        <a href="profil.php">Profil</a>
    </div>
</div>

<div class="container">

    <!-- USER INFO -->
    <div class="user-box">
        <h3>Halo, <?= $_SESSION['nama']; ?></h3>
        <p>Isi data penyewaan dengan benar ya</p>
    </div>

    <!-- CARD MOBIL -->
    <div class="container-sm">

        <img src="assets/img/<?= $m['gambar']; ?>" style="width:100%;border-radius:12px;margin-bottom:16px;">

        <h2><?= $m['nama_mobil']; ?></h2>

        <p class="harga">
            Rp <?= number_format($m['harga']); ?> / hari
        </p>

        <hr style="border:none;border-top:1px solid #eee;margin:16px 0;">

        <!-- FORM -->
        <form method="post" class="form-box">

            <label>Tanggal Sewa</label>
            <input type="date" name="tanggal" required>

            <label>Lama Sewa (hari)</label>
            <input type="number" name="lama" min="1" required>

            <button class="btn-submit" name="sewa">
                Sewa Sekarang
            </button>

        </form>

    </div>

</div>

<script>
function toggleNav(){
    document.getElementById('navRight').classList.toggle('active');
}
</script>

</body>
</html>