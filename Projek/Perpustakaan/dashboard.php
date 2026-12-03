<?php
session_start();
include 'koneksi.php';

if (
    !isset($_SESSION['status']) ||
    $_SESSION['status'] != "login" ||
    $_SESSION['role'] != 'admin'
) {
    header("location:index.php");
    exit;
}

/* =====================
   STATISTIK ADMIN
===================== */
$q_buku = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku");
$total_buku = mysqli_fetch_assoc($q_buku)['total'];

$q_member = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM users WHERE role='member'"
);
$total_member = mysqli_fetch_assoc($q_member)['total'];

$q_peminjaman = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM peminjaman"
);
$total_peminjaman = mysqli_fetch_assoc($q_peminjaman)['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body class="admin-dashboard">

<div class="main-layout">

    <!-- SIDEBAR -->
    <div class="sidebar admin-sidebar">
        <h3 class="sidebar-title">Menu Admin</h3>

        <p class="user-greeting">
            Halo, <?= htmlspecialchars($_SESSION['username']); ?>!
        </p>

        <ul class="nav-links">
            <li><a href="dashboard.php" class="active-link">Dashboard</a></li>
            <li><a href="kelola_buku.php">Kelola Buku</a></li>
            <li><a href="kelola_member.php">Kelola Member</a></li>
            <li><a href="data_peminjaman_owner.php">Data Peminjaman</a></li>
            <li><a href="katalog.php">Katalog Buku</a></li>
        </ul>

        <div class="sidebar-footer">
            <a href="logout.php"
               class="logout-btn"
               onclick="return confirm('Keluar dari sistem?')">
               Logout
            </a>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="admin-hero-content">
        <div class="hero-content">

            <h1 class="main-title">ADMIN PANEL</h1>

            <div class="stat-container">

                <div class="stat-box">
                    <h2><?= $total_buku; ?></h2>
                    <p>Total Buku</p>
                </div>

                <div class="stat-box">
                    <h2><?= $total_member; ?></h2>
                    <p>Total Member</p>
                </div>

                <div class="stat-box">
                    <h2><?= $total_peminjaman; ?></h2>
                    <p>Total Peminjaman</p>
                </div>

            </div>

            <div class="member-action-area" style="margin-top:40px;">
                <a href="kelola_buku.php" class="catalog-link-member">
                    Kelola Buku →
                </a>
                <a href="kelola_member.php" class="catalog-link-member">
                    Kelola Member →
                </a>
            </div>

        </div>
    </div>

</div>
</body>
</html>
