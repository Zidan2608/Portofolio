<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['role'])){
    header("location:login.php");
    exit;
}

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM mobil WHERE id='$id'");
$m = $data->fetch_assoc();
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
<title>Detail Mobil</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="navbar">
<h2 class="logo">Rental Mobil</h2>

<button class="hamburger" onclick="toggleNav()">
    <span></span><span></span><span></span>
</button>

<div class="nav-right" id="navRight">
    <a href="cars.php">Kembali</a>
    <a href="profil.php">Profil</a>
</div>
</div>

<div class="detail-container">

    <!-- KIRI (GAMBAR) -->
    <div class="detail-img">
        <img src="assets/img/<?php echo $m['gambar']; ?>">
    </div>

    <!-- KANAN (INFO) -->
    <div class="detail-info">

        <h1><?php echo $m['nama_mobil']; ?></h1>

        <p class="harga">
            Rp <?php echo number_format($m['harga']); ?> / hari
        </p>

        <p class="status">
            Status: 
            <span style="color:<?php echo ($m['status']=='Tersedia') ? '#2e7d32' : '#c62828'; ?>">
                <?php echo $m['status']; ?>
            </span>
        </p>

        <!-- SPESIFIKASI -->
        <div class="spec-box">
            <h3>Spesifikasi</h3>
            <div class="spec-grid">
                <div>Merk</div>
                <div><?php echo $m['merk']; ?></div>

                <div>Tahun</div>
                <div><?php echo $m['tahun']; ?></div>

                <div>Bahan Bakar</div>
                <div><?php echo $m['bahan_bakar']; ?></div>

                <div>Transmisi</div>
                <div><?php echo $m['transmisi']; ?></div>

                <div>Kapasitas</div>
                <div><?php echo $m['kursi']; ?> Orang</div>
            </div>
        </div>

        <!-- DESKRIPSI -->
        <div class="desc-box">
            <h3>Deskripsi</h3>
            <p>
                <?php echo isset($m['deskripsi']) ? $m['deskripsi'] : 'Belum ada deskripsi'; ?>
            </p>
        </div>

        <!-- BUTTON -->
        <?php if($m['status']=="Tersedia"){ ?>
            <a href="sewa.php?id=<?php echo $m['id']; ?>">
                <button class="btn-sewa">Sewa Sekarang</button>
            </a>
        <?php }else{ ?>
            <button disabled style="opacity:0.5;cursor:not-allowed;" class="btn-sewa">Mobil Tidak Tersedia</button>
        <?php } ?>

    </div>

</div>

<script>
function toggleNav(){
    document.getElementById('navRight').classList.toggle('active');
}
</script>

</body>
</html>