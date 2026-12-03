<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("location:../login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM mobil WHERE id='$id'");
$m = $data->fetch_assoc();

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];

    $merk = $_POST['merk'];
    $tahun = $_POST['tahun'];
    $bahan_bakar = $_POST['bahan_bakar'];
    $transmisi = $_POST['transmisi'];
    $kursi = $_POST['kursi'];
    $deskripsi = $_POST['deskripsi'];

    /* CEK GAMBAR */
    if($_FILES['gambar']['name'] != ""){
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/".$gambar);

        $conn->query("UPDATE mobil SET
            nama_mobil='$nama',
            harga='$harga',
            status='$status',
            merk='$merk',
            tahun='$tahun',
            bahan_bakar='$bahan_bakar',
            transmisi='$transmisi',
            kursi='$kursi',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id='$id'
        ");
    }else{
        $conn->query("UPDATE mobil SET
            nama_mobil='$nama',
            harga='$harga',
            status='$status',
            merk='$merk',
            tahun='$tahun',
            bahan_bakar='$bahan_bakar',
            transmisi='$transmisi',
            kursi='$kursi',
            deskripsi='$deskripsi'
            WHERE id='$id'
        ");
    }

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
<title>Edit Mobil</title>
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
    <h2>Edit Mobil</h2>
    <button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>
</div>

<div class="container-sm" style="max-width:600px;margin:0;">
<form method="post" enctype="multipart/form-data" class="form-box">

<label>Nama Mobil</label>
<input type="text" name="nama" value="<?php echo $m['nama_mobil']; ?>" required>

<label>Harga</label>
<input type="number" name="harga" value="<?php echo $m['harga']; ?>" required>

<label>Status</label>
<select name="status">
<option value="Tersedia" <?php if($m['status']=="Tersedia") echo "selected"; ?>>Tersedia</option>
<option value="Disewa" <?php if($m['status']=="Disewa") echo "selected"; ?>>Disewa</option>
</select>

<hr style="border:none;border-top:1px solid #eee;margin:8px 0;">

<label>Merk</label>
<input type="text" name="merk" value="<?php echo $m['merk']; ?>">

<label>Tahun</label>
<input type="number" name="tahun" value="<?php echo $m['tahun']; ?>">

<label>Bahan Bakar</label>
<select name="bahan_bakar">
<option value="Bensin" <?php if($m['bahan_bakar']=="Bensin") echo "selected"; ?>>Bensin</option>
<option value="Solar" <?php if($m['bahan_bakar']=="Solar") echo "selected"; ?>>Solar</option>
<option value="Listrik" <?php if($m['bahan_bakar']=="Listrik") echo "selected"; ?>>Listrik</option>
</select>

<label>Transmisi</label>
<select name="transmisi">
<option value="Manual" <?php if($m['transmisi']=="Manual") echo "selected"; ?>>Manual</option>
<option value="Automatic" <?php if($m['transmisi']=="Automatic") echo "selected"; ?>>Automatic</option>
</select>

<label>Kapasitas (Orang)</label>
<input type="number" name="kursi" value="<?php echo $m['kursi']; ?>">

<label>Deskripsi</label>
<textarea name="deskripsi" rows="4"><?php echo $m['deskripsi']; ?></textarea>

<hr style="border:none;border-top:1px solid #eee;margin:8px 0;">

<label>Gambar</label>
<input type="file" name="gambar">
<img src="../assets/img/<?php echo $m['gambar']; ?>" width="120" style="border-radius:8px;margin-top:8px;">

<button name="update" class="btn-submit" style="margin-top:12px;">Update</button>

</form>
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