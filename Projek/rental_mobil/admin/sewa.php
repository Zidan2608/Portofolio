<?php
include "config/koneksi.php";

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM mobil WHERE id='$id'");
$m = $data->fetch_assoc();

if(isset($_POST['sewa'])){

$nama = $_POST['nama'];
$tanggal = $_POST['tanggal'];
$lama = $_POST['lama'];

$total = $lama * $m['harga'];
$kode_invoice = "INV-" . time();

$conn->query("INSERT INTO transaksi VALUES(
NULL,
'$id',
'$nama',
'$tanggal',
'$lama',
'$total',
'Disewa',
'Belum Bayar',
'',
'$kode_invoice'
)");

$last_id = $conn->insert_id;

$conn->query("UPDATE mobil SET status='Disewa' WHERE id='$id'");

echo "<script>
alert('Berhasil sewa, lanjut pembayaran');
window.location='bayar.php?id=$last_id';
</script>";
}
?>

<link rel="stylesheet" href="assets/css/style.css">

<div class="container">

<h2>Sewa Mobil: <?php echo $m['nama_mobil']; ?></h2>

<form method="post" class="form-box">

<input type="text" name="nama" placeholder="Nama Penyewa">
<input type="date" name="tanggal">
<input type="number" name="lama" placeholder="Lama Sewa (hari)">

<button class="btn-submit" name="sewa">Sewa</button>

</form>

</div>