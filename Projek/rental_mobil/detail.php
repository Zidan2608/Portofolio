
<?php
include "config/koneksi.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM mobil WHERE id='$id'");
$m = $data->fetch_assoc();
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
<title>Detail Mobil</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="detail">

<img src="assets/img/<?php echo $m['gambar']; ?>">

<h2><?php echo $m['nama_mobil']; ?></h2>

<p>Harga: Rp <?php echo number_format($m['harga']); ?> / hari</p>

<a href="sewa.php?id=<?php echo $m['id']; ?>">
<button>Sewa Sekarang</button>
</a>

</div>

</body>
</html>
