<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
include "config/koneksi.php";

if(!isset($_SESSION['id_user'])){
header("location:login.php");
exit;
}

$id_user = $_SESSION['id_user'];

$data = $conn->query("
SELECT transaksi.*, mobil.nama_mobil, mobil.gambar, mobil.harga
FROM transaksi
JOIN mobil ON transaksi.id_mobil = mobil.id
WHERE transaksi.id_user='$id_user'
ORDER BY transaksi.id DESC
");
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
<title>Riwayat Sewa - Rental Mobil</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
    <h2 class="logo">Rental Mobil</h2>
    <button class="hamburger" onclick="toggleNav()">
        <span></span><span></span><span></span>
    </button>
    <div class="nav-right" id="navRight">
        <span>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?></span>
        <button class="theme-toggle" onclick="toggleTheme()" title="Ganti Tema">
            <span class="icon"></span>
        </button>
        <a href="cars.php">Home</a>
        <a href="profil.php">Profil</a>
        <a href="user_transaksi.php">Riwayat Saya</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h1>Riwayat Sewa Mobil</h1>

<?php if($data->num_rows > 0){ ?>
<div class="table-responsive">
<table class="table">

<tr>
    <th>No</th>
    <th>Invoice</th>
    <th>Mobil</th>
    <th>Tanggal Sewa</th>
    <th>Kembali</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
while($t = $data->fetch_assoc()){
    // Calculate total
    $start = new DateTime($t['tanggal_sewa']);
    $end = new DateTime($t['tanggal_kembali']);
    $lama = $start->diff($end)->days;
    if($lama == 0) $lama = 1;
    $total = $lama * $t['harga'];

    // Status styling
    $status_class = '';
    $payment_class = '';
    switch($t['status']) {
        case 'Selesai': $status_class = 'status-selesai'; break;
        default: $status_class = 'status-disewa';
    }
    switch($t['status_pembayaran']) {
        case 'Lunas': $payment_class = 'status-lunas'; break;
        case 'Gagal': $payment_class = 'status-belum'; break;
        default: $payment_class = 'status-disewa';
    }
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><strong style="font-size:12px;color:#00f0ff;"><?php echo htmlspecialchars($t['kode_invoice']); ?></strong></td>
    <td>
        <div style="display:flex;align-items:center;gap:10px;">
            <img src="assets/img/<?php echo htmlspecialchars($t['gambar']); ?>" alt="" style="width:50px;height:35px;object-fit:cover;border-radius:6px;">
            <span><?php echo htmlspecialchars($t['nama_mobil']); ?></span>
        </div>
    </td>
    <td><?php echo date("d/m/Y", strtotime($t['tanggal_sewa'])); ?></td>
    <td><?php echo date("d/m/Y", strtotime($t['tanggal_kembali'])); ?></td>
    <td style="color:#30d158;font-weight:600;">Rp <?php echo number_format($total); ?></td>
    <td>
        <div style="display:flex;flex-direction:column;gap:4px;">
            <span class="<?php echo $status_class; ?>" style="font-size:12px;"><?php echo htmlspecialchars($t['status']); ?></span>
            <span class="<?php echo $payment_class; ?>" style="font-size:11px;"><?php echo htmlspecialchars($t['status_pembayaran']); ?></span>
        </div>
    </td>
    <td>
        <a href="invoice_user.php?id=<?php echo $t['id']; ?>" class="btn btn-invoice">Invoice</a>
    </td>
</tr>

<?php } ?>

</table>
</div>
<?php } else { ?>
<div class="empty-state">
    <p>Belum ada riwayat sewa.<br>Silakan pesan mobil pertama Anda!</p>
    <a href="cars.php" class="btn-search" style="display:inline-block;margin-top:16px;text-decoration:none;">Lihat Mobil</a>
</div>
<?php } ?>

</div>

<script>
function toggleNav(){
    document.getElementById('navRight').classList.toggle('active');
}
function toggleTheme(){
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
}
document.addEventListener('DOMContentLoaded', function(){
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
});
</script>

</body>
</html>