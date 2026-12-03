<?php
session_start();

/* CEK ADMIN */
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:../login.php");
    exit;
}

include "../config/koneksi.php";

/* TOTAL DATA */
$total_mobil = $conn->query("SELECT * FROM mobil")->num_rows;
$total_sewa = $conn->query("SELECT * FROM transaksi")->num_rows;
$total_user = $conn->query("SELECT * FROM users")->num_rows;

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
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="admin-container">

<!-- Sidebar Toggle (mobile) -->
<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<h2>Admin Panel</h2>

<a href="dashboard.php" class="active">Dashboard</a>
<a href="mobil.php">Kelola Mobil</a>
<a href="transaksi.php">Data Transaksi</a>
<a href="user.php">Data User</a>
<a href="../logout.php">Logout</a>

</div>

<!-- CONTENT -->
<div class="content">

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2>Dashboard</h2>
    <button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>
</div>

<!-- CARD -->
<div class="dashboard-cards">

<div class="card-dashboard">
<h3>Total Mobil</h3>
<p><?php echo $total_mobil ?></p>
</div>

<div class="card-dashboard">
<h3>Total Transaksi</h3>
<p><?php echo $total_sewa ?></p>
</div>

<div class="card-dashboard">
<h3>Total User</h3>
<p><?php echo $total_user ?></p>
</div>

</div>

<!-- DATA MOBIL -->
<h2>Data Mobil</h2>

<div class="table-responsive">
<table class="table">

<tr>
<th>No</th>
<th>Nama Mobil</th>
<th>Harga</th>
<th>Status</th>
</tr>

<?php 
$no = 1;
while($m=$data->fetch_assoc()){ 
?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $m['nama_mobil']; ?></td>

<td>Rp <?php echo number_format($m['harga']); ?></td>

<td>
<span style="color:<?php echo ($m['status']=='Tersedia') ? '#2e7d32' : '#c62828'; ?>">
<?php echo $m['status']; ?>
</span>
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
    icon.textContent = newTheme === 'light' ? '🌙' : '☀️';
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