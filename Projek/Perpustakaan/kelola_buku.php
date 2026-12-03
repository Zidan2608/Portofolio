<?php
session_start();
include 'koneksi.php';

/* ================== CEK LOGIN & ROLE ================== */
if (
    !isset($_SESSION['status']) ||
    $_SESSION['status'] !== "login" ||
    !in_array($_SESSION['role'], ['admin', 'owner'])
) {
    header("Location: index.php");
    exit;
}

$isAdmin = ($_SESSION['role'] === 'admin');
$pesan = "";

/* =====================================================
   KUNCI AKSI: OWNER TIDAK BOLEH CRUD
===================================================== */
if (!$isAdmin && (
    isset($_POST['tambah']) ||
    isset($_POST['update']) ||
    (isset($_GET['aksi']) && in_array($_GET['aksi'], ['edit', 'hapus']))
)) {
    header("Location: kelola_buku.php");
    exit;
}

/* ================== TAMBAH BUKU (ADMIN) ================== */
if ($isAdmin && isset($_POST['tambah'])) {
    $judul   = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $tahun   = (int) $_POST['tahun_terbit'];
    $stok    = (int) $_POST['stok'];

    $query = "INSERT INTO buku (judul, penulis, tahun_terbit, stok)
              VALUES ('$judul', '$penulis', '$tahun', '$stok')";

    if (mysqli_query($koneksi, $query)) {
        $pesan = "<p class='pesan-sukses'>✅ Buku berhasil ditambahkan</p>";
    } else {
        $pesan = "<p class='pesan-gagal'>❌ Gagal menambah buku</p>";
    }
}

/* ================== HAPUS BUKU (ADMIN) ================== */
if ($isAdmin && isset($_GET['aksi']) && $_GET['aksi'] === 'hapus') {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku=$id");
    header("Location: kelola_buku.php");
    exit;
}

/* ================== AMBIL DATA EDIT (ADMIN) ================== */
$buku_edit = null;
if ($isAdmin && isset($_GET['aksi']) && $_GET['aksi'] === 'edit') {
    $id = (int) $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku=$id");
    $buku_edit = mysqli_fetch_assoc($result);
}

/* ================== UPDATE BUKU (ADMIN) ================== */
if ($isAdmin && isset($_POST['update'])) {
    $id      = (int) $_POST['id_buku'];
    $judul   = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $tahun   = (int) $_POST['tahun_terbit'];
    $stok    = (int) $_POST['stok'];

    mysqli_query(
        $koneksi,
        "UPDATE buku SET
            judul='$judul',
            penulis='$penulis',
            tahun_terbit='$tahun',
            stok='$stok'
         WHERE id_buku=$id"
    );

    header("Location: kelola_buku.php");
    exit;
}

/* ================== DATA BUKU ================== */
$data_buku = mysqli_query(
    $koneksi,
    "SELECT * FROM buku ORDER BY id_buku DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Buku</title>
    <link rel="stylesheet" href="style.css?v=101">
</head>

<body class="admin-page">

<div class="admin-container">

    <h1 class="admin-title">Kelola Buku</h1>
    <p class="admin-subtitle">
        <?= $isAdmin ? "Manajemen Koleksi Perpustakaan" : "Katalog Buku (Read Only)"; ?>
    </p>

    <!-- TOMBOL KEMBALI -->
    <a class="btn-back"
       href="<?= $_SESSION['role'] === 'owner' ? 'dashboard_owner.php' : 'dashboard.php'; ?>">
        ← Kembali ke Dashboard
    </a>

    <?= $pesan; ?>

    <!-- FORM TAMBAH / EDIT (ADMIN ONLY) -->
    <?php if ($isAdmin): ?>
    <div class="admin-box">
        <h2><?= $buku_edit ? "Edit Buku" : "Tambah Buku"; ?></h2>

        <form method="POST">
            <?php if ($buku_edit): ?>
                <input type="hidden" name="id_buku" value="<?= $buku_edit['id_buku']; ?>">
            <?php endif; ?>

            <label>Judul Buku</label>
            <input type="text" name="judul"
                   value="<?= $buku_edit['judul'] ?? ''; ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis"
                   value="<?= $buku_edit['penulis'] ?? ''; ?>" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                   value="<?= $buku_edit['tahun_terbit'] ?? ''; ?>" required>

            <label>Stok</label>
            <input type="number" name="stok"
                   value="<?= $buku_edit['stok'] ?? ''; ?>" required>

            <button type="submit" name="<?= $buku_edit ? 'update' : 'tambah'; ?>">
                <?= $buku_edit ? 'Simpan Perubahan' : 'Tambah Buku'; ?>
            </button>

            <?php if ($buku_edit): ?>
                <a class="btn-cancel" href="kelola_buku.php">Batal</a>
            <?php endif; ?>
        </form>
    </div>
    <?php endif; ?>

    <!-- TABEL BUKU -->
    <div class="admin-box table-box">
        <h2>Daftar Buku</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Stok</th>
                <?php if ($isAdmin): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>

            <?php if (mysqli_num_rows($data_buku) > 0): ?>
                <?php $no = 1; while ($b = mysqli_fetch_assoc($data_buku)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($b['judul']); ?></td>
                    <td><?= htmlspecialchars($b['penulis']); ?></td>
                    <td><?= $b['tahun_terbit']; ?></td>
                    <td><?= $b['stok']; ?></td>

                    <?php if ($isAdmin): ?>
                    <td>
                        <a class="btn-edit"
                           href="kelola_buku.php?aksi=edit&id=<?= $b['id_buku']; ?>">
                            Edit
                        </a>
                        <a class="btn-delete"
                           href="kelola_buku.php?aksi=hapus&id=<?= $b['id_buku']; ?>"
                           onclick="return confirm('Hapus buku ini?')">
                            Hapus
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $isAdmin ? 6 : 5; ?>" style="text-align:center;">
                        Belum ada data buku
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

</div>

</body>
</html>
