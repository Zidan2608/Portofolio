<?php
include "config/koneksi.php";

$id = $_GET['id'];

$data = $conn->query("
SELECT transaksi.*, mobil.*
FROM transaksi
JOIN mobil ON transaksi.id_mobil = mobil.id
WHERE transaksi.id='$id'
");

$t = $data->fetch_assoc();

/* HITUNG */
$start = new DateTime($t['tanggal_sewa']);
$end = new DateTime($t['tanggal_kembali']);
$lama = $start->diff($end)->days;
if($lama == 0) $lama = 1;

$total = $lama * $t['harga'];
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
<title>Invoice</title>

<style>

/* ===============================
   PAGE A4
=============================== */
body{
    font-family: Arial, sans-serif;
    background:#eee;
}

.invoice{
    width:210mm;
    min-height:297mm;
    margin:auto;
    background:white;
    padding:40px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

/* ===============================
   HEADER
=============================== */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:2px solid #03ac0e;
    padding-bottom:10px;
}

.title{
    font-size:24px;
    font-weight:bold;
}

.invoice-id{
    text-align:right;
    font-size:14px;
}

/* ===============================
   SECTION
=============================== */
.section{
    margin-top:25px;
}

.section h3{
    margin-bottom:10px;
    color:#03ac0e;
}

/* ===============================
   TABLE
=============================== */
.table{
    width:100%;
    border-collapse:collapse;
}

.table th{
    background:#03ac0e;
    color:white;
    padding:10px;
    text-align:left;
}

.table td{
    padding:10px;
    border-bottom:1px solid #ddd;
}

/* ===============================
   TOTAL
=============================== */
.total{
    margin-top:20px;
    text-align:right;
}

.total h2{
    color:#03ac0e;
}

/* ===============================
   FOOTER
=============================== */
.footer{
    margin-top:40px;
    text-align:center;
    font-size:14px;
}

/* ===============================
   PRINT BUTTON
=============================== */
.print{
    text-align:center;
    margin:20px;
}

button{
    padding:10px 20px;
    border:none;
    background:#03ac0e;
    color:white;
    cursor:pointer;
}

/* PRINT MODE */
@media print{
    body{
        background:white;
    }
    .print{
        display:none;
    }
    .invoice{
        box-shadow:none;
        margin:0;
    }
}

</style>

</head>

<body>

<div class="invoice">

<!-- HEADER -->
<div class="header">
    <div class="title">RENTAL MOBIL</div>
    <div class="invoice-id">
        Invoice #<?php echo $t['id']; ?><br>
        <?php echo date("d-m-Y"); ?>
    </div>
</div>

<!-- DATA PENYEWA -->
<div class="section">
    <h3>Data Penyewa</h3>
    <p>Nama: <?php echo $t['nama_penyewa']; ?></p>
    <p>Tanggal Sewa: <?php echo $t['tanggal_sewa']; ?></p>
    <p>Tanggal Kembali: <?php echo $t['tanggal_kembali']; ?></p>
</div>

<!-- SPESIFIKASI MOBIL -->
<div class="section">
    <h3>Spesifikasi Mobil</h3>
    <p>Mobil: <?php echo $t['nama_mobil']; ?></p>
    <p>Merk: <?php echo $t['merk']; ?></p>
    <p>Tahun: <?php echo $t['tahun']; ?></p>
    <p>Bahan Bakar: <?php echo $t['bahan_bakar']; ?></p>
    <p>Transmisi: <?php echo $t['transmisi']; ?></p>
    <p>Kapasitas: <?php echo $t['kursi']; ?> orang</p>
</div>

<!-- RINCIAN -->
<div class="section">
    <h3>Rincian Biaya</h3>

    <table class="table">
        <tr>
            <th>Keterangan</th>
            <th>Jumlah</th>
        </tr>

        <tr>
            <td>Harga / Hari</td>
            <td>Rp <?php echo number_format($t['harga']); ?></td>
        </tr>

        <tr>
            <td>Lama Sewa</td>
            <td><?php echo $lama; ?> hari</td>
        </tr>

        <tr>
            <td>Total</td>
            <td>Rp <?php echo number_format($total); ?></td>
        </tr>
    </table>

    <div class="total">
        <h2>Total: Rp <?php echo number_format($total); ?></h2>
        <p>Status: <?php echo $t['status_pembayaran']; ?></p>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    Terima kasih telah menggunakan layanan kami
</div>

</div>

<div class="print">
    <button onclick="window.print()">Print</button>
</div>

</body>
</html>