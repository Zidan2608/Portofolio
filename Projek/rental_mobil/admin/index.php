<?php
session_start();

if($_SESSION['role'] != "admin"){
header("location:../login.php");
}
include "../config/koneksi.php";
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
<title>Data Mobil</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
<h2>Admin Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="mobil.php" class="active">Kelola Mobil</a>
<a href="transaksi.php">Transaksi</a>
<a href="user.php">User</a>
<a href="../logout.php">Logout</a>
</div>

<div class="content">

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2>Data Mobil</h2>
    <button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>
</div>

<a href="tambah_mobil.php" class="btn btn-tambah">+ Tambah Mobil</a>

<div class="table-responsive">
<table class="table">
<tr>
<th>No</th>
<th>Nama</th>
<th>Harga</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($m = $data->fetch_assoc()) { ?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo htmlspecialchars($m['nama_mobil']); ?></td>
<td>Rp <?php echo number_format($m['harga']); ?></td>
<td><?php echo $m['status']; ?></td>
<td>
    <a href="edit_mobil.php?id=<?php echo $m['id']; ?>" class="btn btn-edit">Edit</a>
    <a href="mobil.php?hapus=<?php echo $m['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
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
    document.body.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    const icon = document.querySelector('.theme-toggle-login .icon');
    if(icon) icon.textContent = newTheme === 'light' ? '🌙' : '☀️';
}
document.addEventListener('DOMContentLoaded', function(){
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    document.body.setAttribute('data-theme', savedTheme);
    const icon = document.querySelector('.theme-toggle-login .icon');
    if(icon) icon.textContent = savedTheme === 'light' ? '🌙' : '☀️';
});
</script>
</body>
</html>