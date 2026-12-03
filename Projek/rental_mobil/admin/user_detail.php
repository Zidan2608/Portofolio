<?php
session_start();

if($_SESSION['role']!="admin"){
    header("location:../login.php");
    exit;
}

include "../config/koneksi.php";

if(!isset($_GET['id'])){
    header("location:user.php");
    exit;
}

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM users WHERE id='$id'");
$user = $data->fetch_assoc();

if(!$user){
    header("location:user.php");
    exit;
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
<title>Detail User</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
<h2>Admin</h2>
<a href="dashboard.php">Dashboard</a>
<a href="mobil.php">Kelola Mobil</a>
<a href="transaksi.php">Transaksi</a>
<a href="user.php" class="active">User</a>
<a href="../logout.php">Logout</a>
</div>

<div class="content">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
    <h2 style="margin:0;">Detail User</h2>
    <a href="user.php" class="btn" style="background-color:#666;">Kembali</a>
</div>

<div class="profil-container" style="max-width: 100%; margin: 0;">

    <div class="profil-header">
        <div class="profil-avatar"></div>
        <h2><?php echo htmlspecialchars($user['nama']); ?></h2>
        <p>@<?php echo htmlspecialchars($user['username']); ?> | Role: <?php echo htmlspecialchars($user['role']); ?></p>
    </div>

    <!-- SECTION 1: DATA DIRI -->
    <div class="profil-section">
        <h3>Data Diri</h3>
        <div class="profil-grid">
            <div class="profil-field">
                <label>Nama Lengkap</label>
                <div style="padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee;"><?= htmlspecialchars($user['nama'] ?? '-') ?></div>
            </div>
            <div class="profil-field">
                <label>Username</label>
                <div style="padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee;"><?= htmlspecialchars($user['username'] ?? '-') ?></div>
            </div>
            <div class="profil-field">
                <label>No. Telepon</label>
                <div style="padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee;"><?= htmlspecialchars($user['telepon'] ?? '-') ?></div>
            </div>
            <div class="profil-field">
                <label>Tanggal Lahir</label>
                <div style="padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee;"><?= htmlspecialchars($user['tanggal_lahir'] ?? '-') ?></div>
            </div>
            <div class="profil-field">
                <label>Jenis Kelamin</label>
                <div style="padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee;"><?= htmlspecialchars($user['jenis_kelamin'] ?? '-') ?></div>
            </div>
            <div class="profil-field full-width">
                <label>Alamat</label>
                <div style="padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee; min-height: 60px;"><?= nl2br(htmlspecialchars($user['alamat'] ?? '-')) ?></div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: DOKUMEN -->
    <div class="profil-section">
        <h3>Dokumen Identitas</h3>
        <div class="profil-grid">
            
            <div class="profil-field">
                <label>KTP (NIK: <?= htmlspecialchars($user['no_ktp'] ?? '-') ?>)</label>
                <?php if(!empty($user['foto_ktp'])){ ?>
                <div class="doc-preview" style="border: 1px solid #eee; padding: 10px; border-radius: 10px; text-align: center; background: #fafafa;">
                    <img src="../assets/img/profil/<?= $user['foto_ktp'] ?>" alt="KTP" style="max-width: 100%; border-radius: 8px;">
                </div>
                <?php } else { ?>
                <div style="padding: 15px; text-align: center; background: #fff0f0; color: #d32f2f; border-radius: 8px; border: 1px dashed #ef9a9a;">
                    KTP Belum Diunggah
                </div>
                <?php } ?>
            </div>
            
            <div class="profil-field">
                <label>SIM (Nomor: <?= htmlspecialchars($user['no_sim'] ?? '-') ?>)</label>
                <?php if(!empty($user['foto_sim'])){ ?>
                <div class="doc-preview" style="border: 1px solid #eee; padding: 10px; border-radius: 10px; text-align: center; background: #fafafa;">
                    <img src="../assets/img/profil/<?= $user['foto_sim'] ?>" alt="SIM" style="max-width: 100%; border-radius: 8px;">
                </div>
                <?php } else { ?>
                <div style="padding: 15px; text-align: center; background: #fff0f0; color: #d32f2f; border-radius: 8px; border: 1px dashed #ef9a9a;">
                    SIM Belum Diunggah
                </div>
                <?php } ?>
            </div>

        </div>
    </div>

</div>

</div>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('sidebarOverlay').classList.toggle('active');
}
</script>

</body>
</html>
