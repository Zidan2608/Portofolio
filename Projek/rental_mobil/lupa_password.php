<?php
session_start();
include "config/koneksi.php";

if(isset($_SESSION['role'])) {
    header("location: index.php");
    exit;
}

$error = '';
$success = '';

if(isset($_POST['kirim'])) {
    $email = $conn->real_escape_string($_POST['email']);

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0) {
        $user = $check->fetch_assoc();

        // Generate token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Store token in database
        $conn->query("UPDATE users SET reset_token='$token', reset_expires='$expires' WHERE id=" . $user['id']);

        // Build reset link
        $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
        $script_path = dirname($_SERVER['SCRIPT_NAME']);
        $reset_link = $base_url . $script_path . "/reset_password.php?token=" . $token;

        // Demo mode: show the link (in production, use mail() or PHPMailer)
        $success = "Link reset sudah dikirim ke email Anda.<br><br>";
        $success .= "<strong>Demo Mode - Link Reset:</strong><br>";
        $success .= "<a href='$reset_link' style='color:#30d158;word-break:break-all;'>$reset_link</a>";
    } else {
        $error = "Email tidak ditemukan dalam sistem.";
    }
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
<title>Lupa Password - Rental Mobil</title>
<link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>

<div class="login-box">
<div class="logo">Lupa Password<span class="logo-sub">Rental Mobil</span></div>

<?php if($error){ ?>
<div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<?php if($success){ ?>
<div class="alert-success" style="text-align:left;">
    <p><strong>Berhasil!</strong></p>
    <p style="margin-top:8px;"><?php echo $success; ?></p>
</div>
<?php } else { ?>
<form method="post">
    <input type="email" name="email" placeholder="Masukkan email Anda" required>
    <button name="kirim">Kirim Link Reset</button>
</form>
<?php } ?>

<div class="forgot-password" style="margin-top:20px;">
    <a href="login.php">← Kembali ke Login</a>
</div>

<div class="register">
    Ingat password? <a href="login.php">Login</a>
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