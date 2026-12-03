<?php
include "config/koneksi.php";

if(isset($_POST['daftar'])){

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];

// Check if username or email already exists
$check = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
if($check->num_rows > 0) {
    echo "<script>alert('Username atau email sudah terdaftar!'); window.location='register.php';</script>";
    exit;
}

// Insert with email
$conn->query("INSERT INTO users VALUES(NULL,'$nama','$username','$password','user','$email',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL)");

echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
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
<title>Register - Rental Mobil</title>
<link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>

<div class="login-box">

<div class="logo">Daftar Akun<span class="logo-sub">Rental Mobil</span></div>

<form method="post">

<input type="text" name="nama" placeholder="Nama Lengkap" required>

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password (min 6 karakter)" required minlength="6">

<button name="daftar">Daftar Akun</button>

</form>

<div class="register">
Sudah punya akun? <a href="login.php">Login</a>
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