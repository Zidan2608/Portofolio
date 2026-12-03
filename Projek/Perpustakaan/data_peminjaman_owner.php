<?php
session_start();
include 'koneksi.php';

/* =========================
   PROTEKSI ROLE OWNER
========================= */
if (
    !isset($_SESSION['status']) ||
    !in_array($_SESSION['role'], ['owner', 'admin'])
) {
    header("Location: index.php");
    exit;
}

/* =========================
   QUERY DATA PEMINJAMAN
========================= */
$result = mysqli_query($koneksi, "
    SELECT 
        p.id_peminjaman,
        u.username AS nama_member,
        b.judul AS judul_buku,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.status
    FROM peminjaman p
    JOIN users u ON p.id_user = u.id_user
    JOIN buku b ON p.id_buku = b.id_buku
    ORDER BY p.tanggal_pinjam DESC
");

/* CEK QUERY */
if (!$result) {
    die('Query error: ' . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <link rel="stylesheet" href="style.css?v=1">
</head>

<body class="admin-page">

<div class="admin-container">

    <a href="<?= $_SESSION['role'] === 'admin'
    ? 'dashboard.php'
    : 'dashboard_owner.php'; ?>"
   class="back-link-hero">
    ← Kembali ke Dashboard
</a>


    <h1 class="admin-title">DATA PEMINJAMAN</h1>
    <p class="admin-subtitle">Riwayat Aktivitas Peminjaman Buku</p>

    <div class="admin-box table-box">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Member</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_member']); ?></td>
                            <td><?= htmlspecialchars($row['judul_buku']); ?></td>
                            <td><?= $row['tanggal_pinjam']; ?></td>
                            <td><?= $row['tanggal_kembali']; ?></td>
                            <td>
                                <span class="<?= $row['status'] === 'dipinjam'
                                    ? 'status-dipinjam'
                                    : 'status-kembali'; ?>">
                                    <?= ucfirst($row['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada data peminjaman
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>
</body>
</html>
