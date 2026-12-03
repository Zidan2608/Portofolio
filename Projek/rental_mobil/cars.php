<?php
session_start();

/* CEK LOGIN */
if(!isset($_SESSION['role'])){
    header("location:login.php");
    exit;
}

/* CEK ROLE (ADMIN JANGAN MASUK KE USER) */
if($_SESSION['role']=="admin"){
    header("location:admin/dashboard.php");
    exit;
}

include "config/koneksi.php";

/* ================================
   SEARCH & FILTER LOGIC
=============================== */
$conditions = [];

// Search by name (LIKE query)
if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $conditions[] = "nama_mobil LIKE '%$search%'";
}

// Price range filter
if(isset($_GET['min_price']) && is_numeric($_GET['min_price'])) {
    $min_price = (int)$_GET['min_price'];
    $conditions[] = "harga >= $min_price";
}

if(isset($_GET['max_price']) && is_numeric($_GET['max_price'])) {
    $max_price = (int)$_GET['max_price'];
    $conditions[] = "harga <= $max_price";
}

// Status filter
if(isset($_GET['status']) && !empty($_GET['status'])) {
    $status = $conn->real_escape_string($_GET['status']);
    $conditions[] = "status = '$status'";
}

// Transmisi filter
if(isset($_GET['transmisi']) && !empty($_GET['transmisi'])) {
    $transmisi = $conn->real_escape_string($_GET['transmisi']);
    $conditions[] = "transmisi = '$transmisi'";
}

// Build final query
if(count($conditions) > 0) {
    $where_clause = "WHERE " . implode(" AND ", $conditions);
    $query = "SELECT * FROM mobil $where_clause ORDER BY id DESC";
} else {
    $query = "SELECT * FROM mobil ORDER BY id DESC";
}

$data = $conn->query($query);
$total_results = $data->num_rows;

// Check if any filters are active
$has_filters = isset($_GET['search']) || isset($_GET['min_price']) || isset($_GET['max_price']) || isset($_GET['status']) || isset($_GET['transmisi']);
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
<title>Rental Mobil</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="navbar">

    <h2 class="logo">Rental Mobil</h2>

    <button class="hamburger" onclick="toggleNav()">
        <span></span><span></span><span></span>
    </button>

    <div class="nav-right" id="navRight">
        <span>Halo, <?php echo $_SESSION['nama']; ?></span>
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

<h1>Daftar Mobil Tersedia</h1>

<!-- SEARCH & FILTER BOX -->
<div class="search-filter-box">
    <form method="GET" action="cars.php" class="search-form">
        <div class="search-row">
            <div class="search-group">
                <label for="search">Cari Mobil</label>
                <input type="text" name="search" id="search" placeholder="Ketik nama mobil..."
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            </div>

            <div class="search-group">
                <label for="min_price">Harga Min</label>
                <input type="number" name="min_price" id="min_price" placeholder="0" min="0"
                       value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>">
            </div>

            <div class="search-group">
                <label for="max_price">Harga Max</label>
                <input type="number" name="max_price" id="max_price" placeholder="999999999" min="0"
                       value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">
            </div>

            <div class="search-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                    <option value="Disewa" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Disewa') ? 'selected' : ''; ?>>Disewa</option>
                </select>
            </div>

            <div class="search-group">
                <label for="transmisi">Transmisi</label>
                <select name="transmisi" id="transmisi">
                    <option value="">Semua</option>
                    <option value="Manual" <?php echo (isset($_GET['transmisi']) && $_GET['transmisi'] == 'Manual') ? 'selected' : ''; ?>>Manual</option>
                    <option value="Matic" <?php echo (isset($_GET['transmisi']) && $_GET['transmisi'] == 'Matic') ? 'selected' : ''; ?>>Matic</option>
                </select>
            </div>

            <div class="search-buttons">
                <button type="submit" class="btn-search">Cari</button>
                <a href="cars.php" class="btn-reset">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- RESULTS INFO -->
<?php if($has_filters){ ?>
<div class="search-results-info">
    <?php if($total_results > 0){ ?>
        Ditemukan <strong><?php echo $total_results; ?></strong> mobil sesuai pencarian
    <?php } else { ?>
        Tidak ada mobil yang sesuai dengan kriteria pencarian
    <?php } ?>
</div>
<?php } ?>

<!-- MOBIL GRID -->
<div class="mobil-grid">

<?php
if($total_results > 0){
    while($m = $data->fetch_assoc()){
?>

<div class="mobil-card">

<img src="assets/img/<?php echo $m['gambar']; ?>" alt="<?php echo htmlspecialchars($m['nama_mobil']); ?>">

<div class="mobil-card-content">
    <h3><?php echo htmlspecialchars($m['nama_mobil']); ?></h3>

    <p class="harga">
        Rp <?php echo number_format($m['harga']); ?> / hari
    </p>

    <p class="status">
        <?php echo $m['merk']; ?> • <?php echo $m['transmisi']; ?> • <?php echo $m['kursi']; ?> Kursi
    </p>

    <span class="status-badge status-<?php echo strtolower($m['status']); ?>">
        <?php echo $m['status']; ?>
    </span>

    <a href="detail_mobil.php?id=<?php echo $m['id']; ?>">
    <button class="btn-sewa">Lihat Detail</button>
    </a>
</div>

</div>

<?php
}
}else{
?>

<div class="empty-state">
    <p>Tidak ada mobil yang ditemukan.<br>Coba ubah kriteria pencarian Anda.</p>
    <a href="cars.php" class="btn-reset" style="display:inline-block;margin-top:16px;">Reset Pencarian</a>
</div>

<?php } ?>

</div>

</div>

<style>
.status-badge{
    display:inline-block;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    margin-bottom:12px;
}
.status-tersedia{
    background:rgba(48, 209, 88, 0.15);
    color:#30d158;
    border:1px solid rgba(48, 209, 88, 0.3);
}
.status-disewa{
    background:rgba(10, 132, 255, 0.15);
    color:#0a84ff;
    border:1px solid rgba(10, 132, 255, 0.3);
}
</style>

<script>
function toggleNav(){
    document.getElementById('navRight').classList.toggle('active');
}

// Theme Toggle
function toggleTheme(){
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
}

// Load saved theme
document.addEventListener('DOMContentLoaded', function(){
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
});
</script>

</body>
</html>