<?php
session_start();
include 'koneksi.php';
include 'statistik_owner.php';

/* =========================
   PROTEKSI ROLE OWNER
========================= */
if (!isset($_SESSION['status']) || $_SESSION['role'] !== 'owner') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Owner</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>

<body class="admin-dashboard owner-dashboard">

<div class="main-layout">

    <!-- SIDEBAR OWNER -->
    <aside class="sidebar admin-sidebar">
        <h3 class="sidebar-title">Owner Panel</h3>

        <ul class="nav-links">
            <li><a href="dashboard_owner.php">Dashboard</a></li>
            <li><a href="kelola_buku.php">Katalog Buku</a></li>
            <li><a href="kelola_member.php">Data Member</a></li>
            <li><a href="data_peminjaman_owner.php">Data Peminjaman</a></li>
        </ul>

        <div class="sidebar-footer">
            <a href="logout.php"
               class="logout-btn"
               onclick="return confirm('Keluar dari sistem?')">
                Logout
            </a>
        </div>
    </aside>

    <!-- CONTENT -->
    <div class="admin-hero-content">
        <div class="hero-content">

            <h1 class="main-title">OWNER DASHBOARD</h1>
            <p class="subtitle">Monitoring & Analisis Perpustakaan</p>

            <!-- STATISTIK UTAMA -->
            <div class="stat-container">

                <div class="stat-box">
                    <h2><?= $data_total_buku['total_buku']; ?></h2>
                    <p>Total Buku</p>
                </div>

                <div class="stat-box">
                    <h2><?= $data_total_member['total_member']; ?></h2>
                    <p>Total Member</p>
                </div>

                <div class="stat-box">
                    <h2><?= $data_total_peminjaman['total_peminjaman']; ?></h2>
                    <p>Total Peminjaman</p>
                </div>

                <div class="stat-box">
                    <h2><?= $data_peminjaman_aktif['peminjaman_aktif']; ?></h2>
                    <p>Peminjaman Aktif</p>
                </div>

                <div class="stat-box">
                    <h2><?= $data_peminjaman_selesai['peminjaman_selesai']; ?></h2>
                    <p>Peminjaman Selesai</p>
                </div>

            </div>

        </div>
    </div>

</div>

</body>
</html>
