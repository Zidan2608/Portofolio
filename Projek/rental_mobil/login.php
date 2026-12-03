<?php
session_start();
include "config/koneksi.php";

/* CEK JIKA SUDAH LOGIN */
if(isset($_SESSION['role'])){
    if($_SESSION['role']=="admin"){
        header("location:admin/dashboard.php");
    }else{
        header("location:index.php");
    }
    exit;
}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

    if($data->num_rows > 0){

        $user = $data->fetch_assoc();

        /* RESET SESSION */
        session_unset();
        session_destroy();
        session_start();

        /* SESSION BARU */
        $_SESSION['id_user'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if($user['role']=="admin"){
            header("location:admin/dashboard.php");
        }else{
            header("location:index.php");
        }
        exit;

    }else{
        $error = "Username atau password salah";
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
<title>Login - Rental Mobil</title>
<link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>

<div class="login-box">

<div class="logo">Rental Mobil<span class="logo-sub">Masuk ke akun Anda</span></div>

<?php if(isset($error)){ ?>
<div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<div class="forgot-password">
    <a href="lupa_password.php">Lupa Password?</a>
</div>

<div class="register">
Belum punya akun? <a href="register.php">Daftar</a>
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