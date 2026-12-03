<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['id_user'])) {
    header("location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$id_user = $_SESSION['id_user'];

// Fetch transaction with car data
$data = $conn->query("
    SELECT transaksi.*, mobil.*, users.nama as nama_user, users.telepon
    FROM transaksi
    JOIN mobil ON transaksi.id_mobil = mobil.id
    JOIN users ON transaksi.id_user = users.id
    WHERE transaksi.id=$id AND transaksi.id_user=$id_user
");

if($data->num_rows === 0) {
    echo "<script>alert('Invoice tidak ditemukan'); window.location='user_transaksi.php';</script>";
    exit;
}

$t = $data->fetch_assoc();

// Calculate rental duration and total
$start = new DateTime($t['tanggal_sewa']);
$end = new DateTime($t['tanggal_kembali']);
$lama = $start->diff($end)->days;
if($lama == 0) $lama = 1;
$total = $lama * $t['harga'];

// Get user email if column exists
$user_email = '-';
$email_col = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
if($email_col && $email_col->num_rows > 0) {
    $user_email = $t['email'] ?? '-';
}

// Status payment styling
$payment_status_class = '';
switch($t['status_pembayaran']) {
    case 'Lunas': $payment_status_class = 'status-lunas'; break;
    case 'Menunggu Verifikasi': $payment_status_class = 'status-disewa'; break;
    case 'Pending': $payment_status_class = 'status-disewa'; break;
    case 'Gagal': $payment_status_class = 'status-belum'; break;
    default: $payment_status_class = 'status-belum';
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
<title>Invoice - <?php echo htmlspecialchars($t['kode_invoice']); ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body{background:#f0f2f5;margin:0;padding:20px;}

.invoice-wrap{
    max-width:800px;
    margin:0 auto;
    background:#1a1a25;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 4px 20px rgba(0,0,0,0.3);
    border:1px solid rgba(255,255,255,0.1);
}

.inv-header{
    background:linear-gradient(135deg, rgba(48, 209, 88, 0.2), rgba(0, 240, 255, 0.1));
    color:white;
    padding:30px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid rgba(48, 209, 88, 0.2);
    position:relative;
}

.inv-header::before{
    content:'';
    position:absolute;
    top:0;left:0;right:0;
    height:4px;
    background:linear-gradient(90deg, #30d158, #00f0ff);
}

.inv-header .brand{font-size:24px;font-weight:800;color:#30d158;text-shadow:0 0 20px rgba(48,209,88,0.5);}
.inv-header .inv-info{text-align:right;}
.inv-header .inv-id{font-size:18px;font-weight:600;margin-bottom:4px;color:#ffffff;}

.inv-body{padding:30px 40px;}

.section{margin-bottom:28px;}
.section h3{
    font-size:13px;font-weight:600;color:#00f0ff;text-transform:uppercase;
    letter-spacing:1px;margin-bottom:16px;padding-bottom:10px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.info-item{display:flex;flex-direction:column;gap:4px;}
.info-item .label{font-size:12px;color:#8e8e93;font-weight:500;}
.info-item .value{font-size:15px;color:#ffffff;font-weight:500;}

.car-flex{display:flex;gap:20px;background:rgba(48,209,88,0.05);padding:20px;border-radius:12px;border:1px solid rgba(48,209,88,0.1);}
.car-img{width:200px;height:130px;border-radius:10px;overflow:hidden;flex-shrink:0;}
.car-img img{width:100%;height:100%;object-fit:cover;}

.car-details{flex:1;}
.car-details h3{font-size:20px;margin:0 0 10px;color:#ffffff;font-weight:700;}
.car-details p{margin:6px 0;font-size:14px;color:#8e8e93;}
.car-details .price{color:#30d158;font-weight:700;font-size:24px;margin-top:12px;text-shadow:0 0 15px rgba(48,209,88,0.4);}

.tbl{width:100%;border-collapse:collapse;background:rgba(255,255,255,0.02);border-radius:12px;overflow:hidden;}
.tbl th{
    background:rgba(48, 209, 88, 0.15);
    color:#00f0ff;padding:14px 20px;text-align:left;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;
}
.tbl td{padding:14px 20px;border-bottom:1px solid rgba(255,255,255,0.05);font-size:14px;color:#8e8e93;}
.tbl tr:last-child td{border-bottom:none;}

.total-box{
    background:linear-gradient(135deg, rgba(48, 209, 88, 0.15), rgba(0, 240, 255, 0.05));
    padding:20px 24px;border-radius:12px;
    display:flex;justify-content:space-between;align-items:center;
    margin-top:16px;border:1px solid rgba(48, 209, 88, 0.2);
}
.total-label{font-size:16px;font-weight:600;color:#ffffff;}
.total-amount{font-size:28px;font-weight:800;color:#30d158;text-shadow:0 0 15px rgba(48,209,88,0.4);}

.inv-footer{
    text-align:center;padding:20px 40px;
    background:rgba(255,255,255,0.02);
    border-top:1px solid rgba(255,255,255,0.05);
    font-size:14px;color:#8e8e93;
}

.inv-actions{
    padding:20px 40px;
    display:flex;gap:12px;
    border-top:1px solid rgba(255,255,255,0.1);
}

.btn-act{
    display:inline-flex;align-items:center;gap:8px;
    padding:12px 20px;border-radius:10px;text-decoration:none;
    font-size:14px;font-weight:600;transition:0.3s;
}

.btn-print{
    background:linear-gradient(135deg, #30d158, #34c759);
    color:white;box-shadow:0 4px 15px rgba(48,209,88,0.3);
}
.btn-print:hover{transform:translateY(-2px);box-shadow:0 6px 25px rgba(48,209,88,0.4);}

.btn-back{
    background:rgba(255,255,255,0.05);color:#8e8e93;
    border:1px solid rgba(255,255,255,0.1);
}
.btn-back:hover{background:rgba(255,255,255,0.1);color:#ffffff;}

.badge{
    display:inline-block;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;
}
.badge-lunas{background:rgba(48,209,88,0.15);color:#30d158;border:1px solid rgba(48,209,88,0.3);}
.badge-pending{background:rgba(0,240,255,0.15);color:#00f0ff;border:1px solid rgba(0,240,255,0.3);}
.badge-gagal{background:rgba(255,55,95,0.15);color:#ff375f;border:1px solid rgba(255,55,95,0.3);}

@media print{
    .inv-actions,.btn-back{display:none !important;}
    .invoice-wrap{box-shadow:none;border:none;}
    body{background:white !important;}
}

@media (max-width:768px){
    .info-grid{grid-template-columns:1fr;}
    .car-flex{flex-direction:column;}
    .car-img{width:100%;height:180px;}
    .inv-header,.inv-body,.inv-footer,.inv-actions{padding:20px;}
    .total-box{flex-direction:column;gap:8px;text-align:center;}
}
</style>
</head>
<body>

<div class="invoice-wrap">
<div class="inv-header">
    <div class="brand">Rental Mobil</div>
    <div class="inv-info">
        <div class="inv-id"><?php echo htmlspecialchars($t['kode_invoice']); ?></div>
        <div style="font-size:13px;color:#8e8e93;"><?php echo date("d M Y", strtotime($t['tanggal_sewa'])); ?></div>
    </div>
</div>

<div class="inv-body">
<div class="section">
    <h3>Data Penyewa</h3>
    <div class="info-grid">
        <div class="info-item"><span class="label">Nama Lengkap</span><span class="value"><?php echo htmlspecialchars($t['nama_penyewa']); ?></span></div>
        <div class="info-item"><span class="label">Email</span><span class="value"><?php echo htmlspecialchars($user_email); ?></span></div>
        <div class="info-item"><span class="label">Telepon</span><span class="value"><?php echo htmlspecialchars($t['telepon'] ?? '-'); ?></span></div>
        <div class="info-item"><span class="label">Tanggal Sewa</span><span class="value"><?php echo date("d M Y", strtotime($t['tanggal_sewa'])); ?></span></div>
    </div>
</div>

<div class="section">
    <h3>Detail Mobil</h3>
    <div class="car-flex">
        <div class="car-img"><img src="assets/img/<?php echo htmlspecialchars($t['gambar']); ?>" alt="<?php echo htmlspecialchars($t['nama_mobil']); ?>"></div>
        <div class="car-details">
            <h3><?php echo htmlspecialchars($t['nama_mobil']); ?></h3>
            <p>Merk: <?php echo htmlspecialchars($t['merk']); ?> | Tahun: <?php echo htmlspecialchars($t['tahun']); ?></p>
            <p>Transmisi: <?php echo htmlspecialchars($t['transmisi']); ?> | Kursi: <?php echo htmlspecialchars($t['kursi']); ?> orang</p>
            <p>Bahan Bakar: <?php echo htmlspecialchars($t['bahan_bakar']); ?></p>
            <p class="price">Rp <?php echo number_format($t['harga']); ?> / hari</p>
        </div>
    </div>
</div>

<div class="section">
    <h3>Rincian Biaya</h3>
    <table class="tbl">
        <thead><tr><th>Keterangan</th><th>Jumlah</th></tr></thead>
        <tbody>
            <tr><td>Harga Sewa per Hari</td><td>Rp <?php echo number_format($t['harga']); ?></td></tr>
            <tr><td>Lama Sewa</td><td><?php echo $lama; ?> hari</td></tr>
            <tr><td>Tanggal Kembali</td><td><?php echo date("d M Y", strtotime($t['tanggal_kembali'])); ?></td></tr>
            <tr><td>Metode Pembayaran</td><td><?php echo htmlspecialchars($t['metode_pembayaran'] ?? '-'); ?></td></tr>
            <tr><td>Status Pembayaran</td>
                <td>
                    <?php
                    $badge_class = 'badge-pending';
                    if($t['status_pembayaran'] == 'Lunas') $badge_class = 'badge-lunas';
                    if($t['status_pembayaran'] == 'Gagal') $badge_class = 'badge-gagal';
                    ?>
                    <span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($t['status_pembayaran']); ?></span>
                </td>
            </tr>
        </tbody>
    </table>
    <div class="total-box">
        <span class="total-label">Total Bayar</span>
        <span class="total-amount">Rp <?php echo number_format($total); ?></span>
    </div>
</div>

<div class="section">
    <h3>Status Transaksi</h3>
    <div class="info-grid">
        <div class="info-item"><span class="label">Status Sewa</span>
            <span class="value">
                <?php
                $status_class = 'status-disewa';
                if($t['status'] == 'Selesai') $status_class = 'status-selesai';
                ?>
                <span class="<?php echo $status_class; ?>"><?php echo htmlspecialchars($t['status']); ?></span>
            </span>
        </div>
        <div class="info-item"><span class="label">Tanggal Kembali</span><span class="value"><?php echo date("d M Y", strtotime($t['tanggal_kembali'])); ?></span></div>
    </div>
</div>
</div>

<div class="inv-footer">
    Terima kasih telah menggunakan layanan Rental Mobil<br>
    <strong style="color:#30d158;">Invoice #<?php echo htmlspecialchars($t['kode_invoice']); ?></strong>
</div>

<div class="inv-actions">
    <a href="user_transaksi.php" class="btn-act btn-back">← Kembali</a>
    <button onclick="window.print()" class="btn-act btn-print">Cetak Invoice</button>
</div>
</div>

</body>
</html>