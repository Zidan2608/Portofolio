<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: index.php?pesan=belum_login");
    exit;
}

if ($_SESSION['role'] != 'member') {
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

$total_pinjam = mysqli_num_rows(
    mysqli_query(
        $koneksi,
        "SELECT id_peminjaman 
         FROM peminjaman 
         WHERE id_user='$id_user'"
    )
);

$sedang_pinjam = mysqli_num_rows(
    mysqli_query(
        $koneksi,
        "SELECT id_peminjaman 
         FROM peminjaman 
         WHERE id_user='$id_user' AND status='dipinjam'"
    )
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Member</title>
    <link rel="stylesheet" href="style.css?v=100">
</head>

<body class="member-dashboard">

<div class="main-layout">

    <!-- SIDEBAR -->
    <div class="sidebar member-sidebar">
        <h3 class="sidebar-title">Menu Anggota</h3>

        <p class="user-greeting">
            Halo, <b><?= htmlspecialchars($username); ?></b>
        </p>

        <ul class="nav-links">
            <li>
                <a href="member_dashboard.php" class="active-link">Beranda</a>
            </li>
            <li>
                <a href="katalog.php">Katalog Buku</a>
            </li>
            <li>
                <a href="peminjaman.php">Riwayat Peminjaman</a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="logout.php"
               class="logout-btn"
               onclick="return confirm('Keluar dari sistem?')">
                Logout
            </a>
        </div>
    </div>

    <!-- HERO DASHBOARD -->
    <div class="hero-dashboard-content">

        <!-- HERO TEXT -->
        <div class="hero-content">
            <p class="subtitle">Welcome to the</p>
            <h1 class="main-title">MEMBER PORTAL</h1>
            <p class="member-info-text">
                Kelola peminjaman dan pantau aktivitas buku Anda
            </p>
        </div>

        <!-- WRAPPER CARD -->
        <div class="member-dashboard-wrapper">

            <!-- STATISTIK -->
            <div class="member-stat-grid">
                <div class="member-stat-card">
                    <h3>Total Peminjaman</h3>
                    <p><?= $total_pinjam; ?></p>
                </div>

                <div class="member-stat-card">
                    <h3>Sedang Dipinjam</h3>
                    <p><?= $sedang_pinjam; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

</html>
