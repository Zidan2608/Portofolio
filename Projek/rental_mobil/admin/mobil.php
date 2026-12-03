<?php
session_start();

/* CEK LOGIN ADMIN (LEBIH AMAN) */
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("location:../login.php");
    exit;
}

include "../config/koneksi.php";

/* HAPUS DATA (OPSIONAL, BIAR 1 FILE) */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM mobil WHERE id='$id'");
    header("location:mobil.php");
    exit;
}

$data = $conn->query("SELECT * FROM mobil");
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
<title>Kelola Mobil</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="admin-container">

<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<h2>Admin Panel</h2>

<a href="dashboard.php">Dashboard</a>
<a href="mobil.php" class="active">Kelola Mobil</a>
<a href="transaksi.php">Transaksi</a>
<a href="user.php">User</a>
<a href="../logout.php">Logout</a>

</div>

<!-- CONTENT -->
<div class="content">

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2>Kelola Mobil</h2>
    <button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>
</div>

<a href="tambah_mobil.php" class="btn btn-tambah">+ Tambah Mobil</a>

<div class="table-responsive">
<table class="table">

<tr>
<th>No</th>
<th>Gambar</th>
<th>Nama Mobil</th>
<th>Harga</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php 
$no = 1;
while($m=$data->fetch_assoc()){ 
?>

<tr>

<td><?php echo $no++; ?></td>

<td>
<img src="../assets/img/<?php echo $m['gambar']; ?>" width="80" style="border-radius:6px;">
</td>

<td><?php echo $m['nama_mobil']; ?></td>

<td>Rp <?php echo number_format($m['harga']); ?></td>

<td>
<span style="color:<?php echo ($m['status']=='Tersedia') ? '#2e7d32' : '#c62828'; ?>">
<?php echo $m['status']; ?>
</span>
</td>

<td>

<a href="edit_mobil.php?id=<?php echo $m['id']; ?>" class="btn btn-edit">
Edit
</a>

<a href="mobil.php?hapus=<?php echo $m['id']; ?>" 
class="btn btn-hapus"
onclick="return confirm('Yakin ingin menghapus mobil ini?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>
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