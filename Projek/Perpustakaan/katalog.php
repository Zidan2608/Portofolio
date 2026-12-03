<?php
session_start();
include 'koneksi.php';

/* ================== CEK LOGIN & ROLE ================== */
$dashboard_link = "index.php"; // fallback jika belum login

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        $dashboard_link = "dashboard.php";
    } elseif ($_SESSION['role'] === 'member') {
        $dashboard_link = "member_dashboard.php";
    } elseif ($_SESSION['role'] === 'owner') {
        $dashboard_link = "owner_dashboard.php";
    }
}

/* ================== REKOMENDASI BUKU ================== */
$query_rekomendasi = "SELECT * FROM buku ORDER BY id_buku DESC LIMIT 4";
$result_rekomendasi = mysqli_query($koneksi, $query_rekomendasi);

/* ================== PENCARIAN ================== */
$keyword = "";
$search_query = "";

if (isset($_GET['search']) && !empty($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    $search_query = " WHERE judul LIKE '%$keyword%' 
                      OR penulis LIKE '%$keyword%'";
}

/* ================== QUERY BUKU UTAMA ================== */
$query = "SELECT * FROM buku" . $search_query;
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku Perpustakaan</title>
    <link rel="stylesheet" href="style.css?v=99">
</head>
<body>

<!-- HERO SECTION -->
<div class="catalog-hero-section">
    <div class="hero-overlay">
        <h1>Katalog Lengkap Perpustakaan</h1>
        <p>Telusuri koleksi literatur antik dan temukan buku favorit Anda.</p>
    </div>
    <a href="<?= $dashboard_link; ?>" class="back-link-hero">← Kembali ke Dashboard</a>
</div>

<!-- KONTEN UTAMA -->
<div class="catalog-container">

    <!-- SEARCH -->
    <div class="search-section">
        <form method="GET" class="search-form">
            <input 
                type="text" 
                name="keyword" 
                placeholder="Cari Judul atau Penulis..." 
                value="<?= htmlspecialchars($keyword); ?>"
            >
            <button type="submit" name="search">Cari</button>
        </form>
    </div>

    <hr>

    <!-- REKOMENDASI -->
    <h3>✨ Rekomendasi Kami</h3>
    <div class="recommendation-list book-list">
        <?php while ($row_rec = mysqli_fetch_assoc($result_rekomendasi)) { ?>
            <div class="book-card recommended-card">
                <h4><?= htmlspecialchars($row_rec['judul']); ?></h4>
                <p>Penulis: <?= htmlspecialchars($row_rec['penulis']); ?></p>
            </div>
        <?php } ?>
    </div>

    <hr>

    <!-- DAFTAR BUKU -->
    <h3>
        <?= empty($keyword) 
            ? "📚 Seluruh Koleksi Buku" 
            : "🔍 Hasil Pencarian: " . htmlspecialchars($keyword); 
        ?>
    </h3>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <div class="book-list main-list">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="book-card">
                    <h3><?= htmlspecialchars($row['judul']); ?></h3>
                    <p><strong>Penulis:</strong> <?= htmlspecialchars($row['penulis']); ?></p>
                    <p><strong>Tahun Terbit:</strong> <?= htmlspecialchars($row['tahun_terbit']); ?></p>
                    <p class="stok">
                        Stok:
                        <?php if ($row['stok'] > 0) { ?>
                            <span class="stok-available">
                                Tersedia (<?= $row['stok']; ?>)
                            </span>
                        <?php } else { ?>
                            <span class="stok-empty">
                                Dipinjam
                            </span>
                        <?php } ?>
                    </p>

                    <!-- TOMBOL PINJAM -->
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'member') { ?>
                        <?php if ($row['stok'] > 0) { ?>
                            <form method="POST" action="peminjaman.php" class="pinjam-form">
                                <input type="hidden" name="id_buku" value="<?= $row['id_buku']; ?>">
                                <button type="submit" name="pinjam">📖 Pinjam Buku</button>
                            </form>
                        <?php } else { ?>
                            <button class="disabled-button" disabled>📖 Tidak Tersedia</button>
                        <?php } ?>
                    <?php } else { ?>
                        <p style="color:red; font-size:0.9em;">Login sebagai member untuk meminjam</p>
                    <?php } ?>

                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <p class="empty-data">📭 Tidak ada buku yang ditemukan.</p>
    <?php } ?>

</div>

</body>
</html>
