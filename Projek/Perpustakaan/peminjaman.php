<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['role'] != 'member') {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$msg = "";

/* ====================== PINJAM BUKU ====================== */
if (isset($_POST['pinjam'])) {
    $id_buku = mysqli_real_escape_string($koneksi, $_POST['id_buku']);
    $tanggal = date('Y-m-d');

    // cek stok
    $cek = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku='$id_buku'");
    $data = mysqli_fetch_assoc($cek);

    if ($data['stok'] > 0) {
        mysqli_query($koneksi, "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, status)
                                VALUES ('$id_user','$id_buku','$tanggal','dipinjam')");
        mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
        $msg = "Berhasil meminjam buku!";
    } else {
        $msg = "Maaf, buku sedang tidak tersedia!";
    }
}

/* ====================== KEMBALIKAN BUKU ====================== */
if (isset($_POST['kembali'])) {
    $id_peminjaman = mysqli_real_escape_string($koneksi, $_POST['id_peminjaman']);
    $tanggal = date('Y-m-d');

    $q = mysqli_query($koneksi, "SELECT id_buku FROM peminjaman WHERE id_peminjaman='$id_peminjaman'");
    $buku = mysqli_fetch_assoc($q);

    mysqli_query($koneksi, "UPDATE peminjaman SET status='dikembalikan', tanggal_kembali='$tanggal' WHERE id_peminjaman='$id_peminjaman'");
    mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku='{$buku['id_buku']}'");

    $msg = "Buku berhasil dikembalikan!";
}

/* ====================== AMBIL RIWAYAT ====================== */
$result = mysqli_query($koneksi, "SELECT p.*, b.judul FROM peminjaman p
                                  JOIN buku b ON p.id_buku = b.id_buku
                                  WHERE p.id_user='$id_user'
                                  ORDER BY p.tanggal_pinjam DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="member-dashboard riwayat-page">

<div class="main-layout">

    <div class="content">

        <div class="riwayat-wrapper">

            <h2>Riwayat Peminjaman Buku</h2>

            <?php if ($msg != "") { ?>
                <p class="success-msg"><?= $msg; ?></p>
            <?php } ?>

            <div class="back-area">
             <a href="member_dashboard.php" class="catalog-link-member">
               ← Kembali ke Beranda
              </a>
            </div>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <table>
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td><?= $row['tanggal_pinjam']; ?></td>
                            <td class="status-<?= $row['status']; ?>">
                                <?= ucfirst($row['status']); ?>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'dipinjam') { ?>
                                    <form method="POST">
                                        <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman']; ?>">
                                        <button type="submit" name="kembali" class="btn-kembali">
                                            Kembalikan
                                        </button>
                                    </form>
                                <?php } else { ?>
                                    <span class="text-muted">Selesai</span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>

                    </tbody>
                </table>

            <?php } else { ?>
                <p class="empty-data">📭 Belum ada riwayat peminjaman.</p>
            <?php } ?>

        </div>
    </div>
</div>

</body>
</html>
