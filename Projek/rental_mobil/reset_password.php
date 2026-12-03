<?php
session_start();
include "config/koneksi.php";

$error = '';
$success = '';
$token = '';

if(isset($_GET['token'])) {
    $token = $conn->real_escape_string($_GET['token']);
    $check = $conn->query("SELECT * FROM users WHERE reset_token='$token' AND reset_expires > NOW()");

    if($check->num_rows === 0) {
        $error = "Link reset sudah kadaluarsa atau tidak valid.<br>Silakan minta link reset yang baru.";
    } else {
        $user = $check->fetch_assoc();

        if(isset($_POST['reset'])) {
            $password = $_POST['password'];
            $password2 = $_POST['password2'];

            if(empty($password) || strlen($password) < 6) {
                $error = "Password minimal 6 karakter.";
            } elseif($password !== $password2) {
                $error = "Konfirmasi password tidak cocok.";
            } else {
                // Update password (plain text - matching existing pattern)
                $conn->query("UPDATE users SET password='$password', reset_token=NULL, reset_expires=NULL WHERE id=" . $user['id']);
                $success = "Password berhasil direset!<br><a href='login.php' style='color:#30d158;'>Klik di sini untuk login</a>";
            }
        }
    }
} else {
    header("location: login.php");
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
<title>Reset Password - Rental Mobil</title>
<link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>

<div class="login-box">
<div class="logo">Reset Password<span class="logo-sub">Rental Mobil</span></div>

<?php if($error){ ?>
<div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<?php if($success){ ?>
<div class="alert-success" style="text-align:center;">
    <p><strong>Berhasil!</strong></p>
    <p style="margin-top:8px;"><?php echo $success; ?></p>
</div>
<?php } else { ?>
<form method="post">
    <input type="password" name="password" placeholder="Password baru (min 6 karakter)" required minlength="6">
    <input type="password" name="password2" placeholder="Konfirmasi password baru" required minlength="6">
    <button name="reset">Reset Password</button>
</form>
<?php } ?>

<div class="register">
    <a href="login.php">← Kembali ke Login</a>
</div>
</div>

<script>
function toggleTheme(){
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    const icon = document.querySelector('.theme-toggle-login .icon');
    icon.textContent = newTheme === 'light' ? '🌙' : '☀️';
}
document.addEventListener('DOMContentLoaded', function(){
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    const icon = document.querySelector('.theme-toggle-login .icon');
    icon.textContent = savedTheme === 'light' ? '🌙' : '☀️';
});
</script>

</body>
</html>