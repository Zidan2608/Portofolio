<?php
session_start();
include 'koneksi.php';

/* ================== CEK LOGIN ADMIN / OWNER ================== */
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
$mode_edit = false;
$data_edit = [];

/* ==========================================================
   KUNCI AKSI: OWNER TIDAK BOLEH CRUD
========================================================== */
if (!$isAdmin && (
    isset($_POST['tambah']) ||
    isset($_POST['update']) ||
    isset($_GET['hapus']) ||
    isset($_GET['edit'])
)) {
    header("Location: kelola_member.php");
    exit;
}

/* ================== TAMBAH MEMBER (ADMIN) ================== */
if ($isAdmin && isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($koneksi, "SELECT id_user FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "<p class='pesan-gagal'>❌ Username sudah digunakan</p>";
    } else {
        mysqli_query($koneksi, "
            INSERT INTO users (username, password, role)
            VALUES ('$username', '$password', 'member')
        ");
        $pesan = "<p class='pesan-sukses'>✅ Member berhasil ditambahkan</p>";
    }
}

/* ================== MODE EDIT (ADMIN) ================== */
if ($isAdmin && isset($_GET['edit'])) {
    $id_user = (int)$_GET['edit'];
    $q = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user=$id_user");
    $data_edit = mysqli_fetch_assoc($q);
    $mode_edit = true;
}

/* ================== UPDATE MEMBER (ADMIN) ================== */
if ($isAdmin && isset($_POST['update'])) {
    $id_user = (int)$_POST['id_user'];
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($koneksi, "
            UPDATE users
            SET username='$username', password='$password'
            WHERE id_user=$id_user
        ");
    } else {
        mysqli_query($koneksi, "
            UPDATE users
            SET username='$username'
            WHERE id_user=$id_user
        ");
    }

    $pesan = "<p class='pesan-sukses'>✅ Data member diperbarui</p>";
}

/* ================== HAPUS MEMBER (ADMIN) ================== */
if ($isAdmin && isset($_GET['hapus'])) {
    $id_user = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id_user=$id_user");
    $pesan = "<p class='pesan-sukses'>🗑️ Member berhasil dihapus</p>";
}

/* ================== DATA MEMBER ================== */
$result = mysqli_query($koneksi, "
    SELECT id_user, username
    FROM users
    WHERE role='member'
    ORDER BY id_user DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Member</title>
    <link rel="stylesheet" href="style.css?v=100">
</head>

<body class="admin-page">

<div class="admin-container">

    <h1 class="admin-title">Kelola Member</h1>
    <p class="admin-subtitle">
        <?= $isAdmin ? "Manajemen Pengguna Perpustakaan" : "Data Member"; ?>
    </p>

    <!-- TOMBOL KEMBALI -->
    <a class="btn-back"
       href="<?= $_SESSION['role'] === 'owner' ? 'dashboard_owner.php' : 'dashboard.php'; ?>">
        ← Kembali ke Dashboard
    </a>

    <?= $pesan; ?>

    <!-- FORM (ADMIN ONLY) -->
    <?php if ($isAdmin): ?>
    <div class="admin-box">
        <h2><?= $mode_edit ? "Edit Member" : "Tambah Member"; ?></h2>

        <form method="POST">
            <?php if ($mode_edit): ?>
                <input type="hidden" name="id_user" value="<?= $data_edit['id_user']; ?>">
            <?php endif; ?>

            <label>Username</label>
            <input type="text" name="username"
                   value="<?= $mode_edit ? htmlspecialchars($data_edit['username']) : '' ?>"
                   required>

            <label>Password <?= $mode_edit ? "(kosongkan jika tidak diubah)" : "" ?></label>
            <input type="password" name="password" <?= $mode_edit ? "" : "required" ?>>

            <?php if ($mode_edit): ?>
                <button type="submit" name="update">Simpan Perubahan</button>
                <a class="btn-cancel" href="kelola_member.php">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah">Tambah Member</button>
            <?php endif; ?>
        </form>
    </div>
    <?php endif; ?>

    <!-- TABEL MEMBER -->
    <div class="admin-box table-box">
        <h2>Daftar Member</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Username</th>
                <?php if ($isAdmin): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>

            <?php $no = 1; while ($m = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($m['username']); ?></td>

                <?php if ($isAdmin): ?>
                <td>
                    <a class="btn-edit" href="?edit=<?= $m['id_user']; ?>">Edit</a>
                    <a class="btn-delete"
                       href="?hapus=<?= $m['id_user']; ?>"
                       onclick="return confirm('Hapus member ini?')">
                        Hapus
                    </a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>
