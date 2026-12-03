<?php
session_start();
include 'koneksi.php';

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // ⬅️ JANGAN DI-HASH DI SINI

    // Ambil user berdasarkan username saja
    $query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {

        $data = mysqli_fetch_assoc($result);

        // 🔐 VERIFIKASI PASSWORD BCRYPT
        if (password_verify($password, $data['password'])) {

            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['status'] = "login";
            $_SESSION['role'] = $data['role'];

            // 🔀 Redirect berdasarkan role
            if ($data['role'] == 'admin') {
                header("Location: dashboard.php");
            } elseif ($data['role'] == 'owner') {
                header("Location: dashboard_owner.php");
            } else {
                header("Location: member_dashboard.php");
            }
            exit;

        } else {
            $error = "Username atau password salah!";
        }

    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>

<body class="login-page">

<div class="login-box">
    <h2>Laterano Library</h2>

    <?php if ($error != "") { ?>
        <p style="color:red; text-align:center;"><?= $error ?></p>
    <?php } ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>

