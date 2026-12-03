<?php
require_once '../dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include "../config/koneksi.php";

/* FILTER (BIAR SAMA KAYAK HALAMAN) */
$where = "";

if(isset($_GET['filter']) && $_GET['filter'] != ""){
    
    $filter = $_GET['filter'];
    $tanggal = $_GET['tanggal'];

    if($filter == "hari"){
        $where = "WHERE DATE(tanggal_sewa) = '$tanggal'";
    }

    elseif($filter == "minggu"){
        $where = "WHERE YEARWEEK(tanggal_sewa, 1) = YEARWEEK('$tanggal', 1)";
    }

    elseif($filter == "bulan"){
        $where = "WHERE MONTH(tanggal_sewa) = MONTH('$tanggal') 
                  AND YEAR(tanggal_sewa) = YEAR('$tanggal')";
    }
}

/* AMBIL DATA */
$data = $conn->query("
SELECT transaksi.*, mobil.nama_mobil
FROM transaksi
JOIN mobil ON transaksi.id_mobil = mobil.id
$where
ORDER BY transaksi.id DESC
");

/* HTML LAPORAN */
$html = '
<h2 style="text-align:center;">Laporan Transaksi Rental Mobil</h2>
<table border="1" cellspacing="0" cellpadding="8" width="100%">
<tr>
<th>No</th>
<th>Mobil</th>
<th>Nama</th>
<th>Tanggal</th>
<th>Total</th>
<th>Status</th>
</tr>
';

$no = 1;
$total = 0;

while($t = $data->fetch_assoc()){

    if($t['status_pembayaran'] == "Lunas"){
        $total += $t['total_harga'];
    }

    $html .= '
    <tr>
        <td>'.$no++.'</td>
        <td>'.$t['nama_mobil'].'</td>
        <td>'.$t['nama_penyewa'].'</td>
        <td>'.$t['tanggal_sewa'].'</td>
        <td>Rp '.number_format($t['total_harga']).'</td>
        <td>'.$t['status_pembayaran'].'</td>
    </tr>
    ';
}

$html .= '
</table>
<h3>Total Pendapatan: Rp '.number_format($total).'</h3>
';

/* GENERATE PDF */
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("laporan.pdf", array("Attachment" => true));