<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$status = $_POST['status'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp,"../assets/img/".$gambar);

$conn->query("INSERT INTO mobil VALUES(NULL,'$nama','$harga','$gambar','$status')");

header("location:mobil.php");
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
<title>Tambah Mobil</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
<h2>Admin</h2>
<a href="dashboard.php">Dashboard</a>
<a href="mobil.php" class="active">Kelola Mobil</a>
<a href="transaksi.php">Transaksi</a>
<a href="user.php">User</a>
<a href="../logout.php">Logout</a>
</div>

<div class="content">

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2>Tambah Mobil</h2>
    <button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>
</div>

<div class="container-sm" style="max-width:600px;margin:0;">
<div class="form-box">

<form method="post" enctype="multipart/form-data">

<label>Nama Mobil</label>
<input type="text" name="nama" required>

<label>Harga per Hari</label>
<input type="number" name="harga" required>

<label>Status</label>
<select name="status">
<option value="Tersedia">Tersedia</option>
<option value="Disewa">Disewa</option>
</select>

<label>Upload Gambar</label>
<input type="file" name="gambar" required>

<button class="btn-submit" name="simpan">
Simpan Mobil
</button>

</form>

</div>
</div>

</div>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('sidebarOverlay').classList.toggle('active');
}
function toggleTheme(){
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    const icon = document.querySelector('.theme-toggle-login .icon');
    if(icon) icon.textContent = newTheme === 'light' ? '🌙' : '☀️';
}
document.addEventListener('DOMContentLoaded', function(){
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    const icon = document.querySelector('.theme-toggle-login .icon');
    if(icon) icon.textContent = savedTheme === 'light' ? '🌙' : '☀️';
});
</script>

</body>
</html>