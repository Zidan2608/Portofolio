<?php
session_start();

if($_SESSION['role']!="admin"){
header("location:../login.php");
}

include "../config/koneksi.php";

/* ======================
   TAMBAH USER
====================== */
if(isset($_POST['tambah'])){
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$conn->query("INSERT INTO users (nama, username, password, role) VALUES('$nama','$username','$password','$role')");
header("location:user.php");
}

/* ======================
   HAPUS USER
====================== */
if(isset($_GET['hapus'])){
$id = $_GET['hapus'];
$conn->query("DELETE FROM users WHERE id='$id'");
header("location:user.php");
}

/* ======================
   AMBIL DATA EDIT
====================== */
$edit = null;
if(isset($_GET['edit'])){
$id = $_GET['edit'];
$dataEdit = $conn->query("SELECT * FROM users WHERE id='$id'");
$edit = $dataEdit->fetch_assoc();
}

/* ======================
   UPDATE USER
====================== */
if(isset($_POST['update'])){
$id = $_POST['id'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$role = $_POST['role'];

$conn->query("UPDATE users SET 
nama='$nama',
username='$username',
role='$role'
WHERE id='$id'");

header("location:user.php");
}

$data = $conn->query("SELECT * FROM users");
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
<title>Kelola User</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
<h2>Admin</h2>
<a href="dashboard.php">Dashboard</a>
<a href="mobil.php">Kelola Mobil</a>
<a href="transaksi.php">Transaksi</a>
<a href="user.php" class="active">User</a>
<a href="../logout.php">Logout</a>
</div>

<div class="content">

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2>Kelola User</h2>
    <button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>
</div>

<div class="container-sm" style="max-width:600px;margin:0 0 24px;">
<div class="form-box">

<form method="post">

<input type="hidden" name="id" value="<?php echo $edit['id'] ?? ''; ?>">

<label>Nama</label>
<input type="text" name="nama" 
value="<?php echo $edit['nama'] ?? ''; ?>" required>

<label>Username</label>
<input type="text" name="username" 
value="<?php echo $edit['username'] ?? ''; ?>" required>

<?php if(!$edit){ ?>
<label>Password</label>
<input type="password" name="password" required>
<?php } ?>

<label>Role</label>
<select name="role">

<option value="admin" 
<?php if(($edit['role'] ?? '')=="admin") echo "selected"; ?>>
Admin
</option>

<option value="user" 
<?php if(($edit['role'] ?? '')=="user") echo "selected"; ?>>
User
</option>

</select>

<br>

<?php if($edit){ ?>
<button class="btn-submit" name="update">Update User</button>
<a href="user.php" class="btn btn-hapus" style="text-align:center;display:block;margin-top:8px;">Batal</a>
<?php }else{ ?>
<button class="btn-submit" name="tambah">Tambah User</button>
<?php } ?>

</form>

</div>
</div>

<div class="table-responsive">
<table class="table">

<tr>
<th>No</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php 
$no=1;
while($u=$data->fetch_assoc()){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $u['nama']; ?></td>
<td><?php echo $u['username']; ?></td>
<td><?php echo $u['role']; ?></td>

<td>

<a href="user_detail.php?id=<?php echo $u['id']; ?>" 
class="btn" style="background-color:#0ea5e9;">Detail</a>

<a href="user.php?edit=<?php echo $u['id']; ?>" 
class="btn btn-edit">Edit</a>

<a href="user.php?hapus=<?php echo $u['id']; ?>" 
class="btn btn-hapus"
onclick="return confirm('Yakin hapus user ini?')">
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