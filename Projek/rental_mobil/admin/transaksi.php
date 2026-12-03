<?php
session_start();

if($_SESSION['role']!="admin"){
    header("location:../login.php");
}

include "../config/koneksi.php";

/* ======================
   VERIFIKASI PEMBAYARAN
====================== */
if(isset($_GET['verifikasi'])){
    $id = $_GET['verifikasi'];

    $conn->query("UPDATE transaksi 
    SET status_pembayaran='Lunas'
    WHERE id='$id'");

    header("location:transaksi.php");
}

/* ======================
   SELESAI TRANSAKSI
====================== */
if(isset($_GET['selesai'])){
    $id = $_GET['selesai'];

    $conn->query("UPDATE transaksi 
    SET status='Selesai'
    WHERE id='$id'");

    $conn->query("UPDATE mobil 
    SET status='Tersedia'
    WHERE id=(SELECT id_mobil FROM transaksi WHERE id='$id')");

    header("location:transaksi.php");
}

/* ======================
   HAPUS TRANSAKSI
====================== */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    $cek = $conn->query("SELECT id_mobil, status FROM transaksi WHERE id='$id'");
    if($cek->num_rows > 0){
        $trx = $cek->fetch_assoc();
        if($trx['status'] == 'Disewa'){
            $id_mobil = $trx['id_mobil'];
            $conn->query("UPDATE mobil SET status='Tersedia' WHERE id='$id_mobil'");
        }
    }

    $conn->query("DELETE FROM transaksi WHERE id='$id'");

    header("location:transaksi.php");
    exit;
}

/* ======================
   FILTER
====================== */
$where = "";

if(isset($_GET['filter']) && $_GET['filter'] != ""){
    
    $filter = $_GET['filter'];
    $tanggal = $_GET['tanggal'];

    if($filter == "hari"){
        $where = "WHERE DATE(transaksi.tanggal_sewa) = '$tanggal'";
    }

    elseif($filter == "minggu"){
        $where = "WHERE YEARWEEK(transaksi.tanggal_sewa, 1) = YEARWEEK('$tanggal', 1)";
    }

    elseif($filter == "bulan"){
        $where = "WHERE MONTH(transaksi.tanggal_sewa) = MONTH('$tanggal') 
                  AND YEAR(transaksi.tanggal_sewa) = YEAR('$tanggal')";
    }
}

/* ======================
   AMBIL DATA
====================== */
$data = $conn->query("
SELECT transaksi.*, mobil.nama_mobil
FROM transaksi
JOIN mobil ON transaksi.id_mobil = mobil.id
$where
ORDER BY transaksi.id DESC
");

/* TOTAL */
$total = 0;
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
<title>Data Transaksi</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="admin-container">

<!-- Sidebar Toggle (mobile) -->
<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<h2>Admin</h2>
<a href="dashboard.php">Dashboard</a>
<a href="mobil.php">Kelola Mobil</a>
<a href="transaksi.php" class="active">Transaksi</a>
<a href="user.php">User</a>
<a href="../logout.php">Logout</a>

</div>

<!-- CONTENT -->
<div class="content">

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2>Data Transaksi</h2>
    <button class="theme-toggle-login" onclick="toggleTheme()" title="Ganti Tema"><span class="icon">🌙</span></button>
</div>

<!-- FILTER BOX -->
<div class="filter-box">
    <h3>Filter Laporan</h3>
    <form method="get" class="filter-form">
        <div class="filter-group">
            <label>Periode</label>
            <select name="filter">
                <option value="hari" <?php if(($_GET['filter'] ?? '')=='hari') echo 'selected'; ?>>Per Hari</option>
                <option value="minggu" <?php if(($_GET['filter'] ?? '')=='minggu') echo 'selected'; ?>>Per Minggu</option>
                <option value="bulan" <?php if(($_GET['filter'] ?? '')=='bulan') echo 'selected'; ?>>Per Bulan</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= $_GET['tanggal'] ?? '' ?>" required>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-submit">Filter</button>
            <a href="transaksi.php" class="btn btn-hapus">Reset</a>
        </div>
    </form>
</div>

<!-- SUMMARY ROW -->
<div class="summary-row">
    <div class="summary-card">
        <h4>Total Pendapatan (Lunas)</h4>
        <p>
        Rp 
        <?php 
        while($temp = $data->fetch_assoc()){
            if($temp['status_pembayaran'] == "Lunas"){
                $total += $temp['total_harga'];
            }
        }
        echo number_format($total);
        ?>
        </p>
    </div>
    <div class="summary-card">
        <a href="laporan_pdf.php?filter=<?= $_GET['filter'] ?? '' ?>&tanggal=<?= $_GET['tanggal'] ?? '' ?>" 
        class="btn btn-edit" target="_blank" style="display:inline-block;margin-top:8px;">
        Export PDF
        </a>
    </div>
</div>

<?php
// RESET QUERY ULANG (karena tadi sudah dipakai hitung total)
$data = $conn->query("
SELECT transaksi.*, mobil.nama_mobil
FROM transaksi
JOIN mobil ON transaksi.id_mobil = mobil.id
$where
ORDER BY transaksi.id DESC
");
?>

<div class="table-responsive">
<table class="table">

<tr>
<th>No</th>
<th>Mobil</th>
<th>Nama</th>
<th>Total</th>
<th>Status Sewa</th>
<th>Pembayaran</th>
<th>Bukti</th>
<th>Aksi</th>
</tr>

<?php 
$no=1;
while($t=$data->fetch_assoc()){
?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $t['nama_mobil']; ?></td>

<td><?php echo $t['nama_penyewa']; ?></td>

<td>Rp <?php echo number_format($t['total_harga']); ?></td>

<td><?php echo $t['status']; ?></td>

<td><?php echo $t['status_pembayaran']; ?></td>

<td>
<?php if($t['bukti_transfer']){ ?>
<img src="../assets/img/<?php echo $t['bukti_transfer']; ?>" width="80" style="border-radius:6px;">
<?php }else{ ?>
<span style="color:#999;font-size:13px;">Belum Upload</span>
<?php } ?>
</td>

<td>

<!-- VERIFIKASI -->
<?php if($t['status_pembayaran']=="Menunggu Verifikasi"){ ?>
<a href="transaksi.php?verifikasi=<?php echo $t['id']; ?>"
class="btn btn-edit" style="margin-bottom:4px;display:inline-block;">
Verifikasi
</a>
<?php } ?>

<!-- SELESAI -->
<?php if($t['status']=="Disewa"){ ?>
<a href="transaksi.php?selesai=<?php echo $t['id']; ?>"
class="btn btn-edit" style="margin-bottom:4px;display:inline-block;"
onclick="return confirm('Selesaikan transaksi ini?')">
Selesai
</a>
<?php } ?>

<!-- INVOICE -->
<a href="../invoice.php?id=<?php echo $t['id']; ?>"
class="btn btn-edit" target="_blank" style="display:inline-block; margin-bottom:4px;">
Invoice
</a>

<!-- HAPUS -->
<a href="transaksi.php?hapus=<?php echo $t['id']; ?>"
class="btn btn-hapus" style="display:inline-block; margin-bottom:4px;"
onclick="return confirm('Yakin ingin menghapus data transaksi ini?')">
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