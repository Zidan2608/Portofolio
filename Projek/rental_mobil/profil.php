<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
include "config/koneksi.php";

/* CEK LOGIN */
if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$pesan = "";
$tipe_pesan = "";

/* ======================
   SIMPAN PROFIL
====================== */
if(isset($_POST['simpan'])){

    $telepon = $conn->real_escape_string($_POST['telepon']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $no_ktp = $conn->real_escape_string($_POST['no_ktp']);
    $no_sim = $conn->real_escape_string($_POST['no_sim']);

    /* Upload KTP */
    $sql_ktp = "";
    if(isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['name'] != ""){
        $ext = pathinfo($_FILES['foto_ktp']['name'], PATHINFO_EXTENSION);
        $nama_ktp = "ktp_" . $id_user . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['foto_ktp']['tmp_name'], "assets/img/profil/" . $nama_ktp);
        $sql_ktp = ", foto_ktp='$nama_ktp'";
    }

    /* Upload SIM */
    $sql_sim = "";
    if(isset($_FILES['foto_sim']) && $_FILES['foto_sim']['name'] != ""){
        $ext = pathinfo($_FILES['foto_sim']['name'], PATHINFO_EXTENSION);
        $nama_sim = "sim_" . $id_user . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['foto_sim']['tmp_name'], "assets/img/profil/" . $nama_sim);
        $sql_sim = ", foto_sim='$nama_sim'";
    }

    $conn->query("UPDATE users SET 
        telepon='$telepon',
        alamat='$alamat',
        tanggal_lahir='$tanggal_lahir',
        jenis_kelamin='$jenis_kelamin',
        no_ktp='$no_ktp',
        no_sim='$no_sim'
        $sql_ktp
        $sql_sim
        WHERE id='$id_user'
    ");

    $pesan = "Profil berhasil diperbarui!";
    $tipe_pesan = "success";

    // Update session nama
    $_SESSION['nama'] = $_POST['nama_lengkap'] ?? $_SESSION['nama'];
    if(isset($_POST['nama_lengkap']) && $_POST['nama_lengkap'] != ""){
        $nama_baru = $conn->real_escape_string($_POST['nama_lengkap']);
        $conn->query("UPDATE users SET nama='$nama_baru' WHERE id='$id_user'");
        $_SESSION['nama'] = $nama_baru;
    }
}

/* AMBIL DATA USER */
$data = $conn->query("SELECT * FROM users WHERE id='$id_user'");
$user = $data->fetch_assoc();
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
<title>Profil Saya</title>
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
        <a href="index.php">Home</a>
        <a href="profil.php">Profil</a>
        <a href="user_transaksi.php">Riwayat Saya</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
<div class="profil-container">

    <!-- HEADER PROFIL -->
    <div class="profil-header">
        <div class="profil-avatar"></div>
        <h2><?php echo $user['nama']; ?></h2>
        <p>@<?php echo $user['username']; ?></p>
    </div>

    <!-- ALERT -->
    <?php if($pesan != ""){ ?>
    <div class="alert alert-<?= $tipe_pesan ?>"><?= $pesan ?></div>
    <?php } ?>

    <form method="post" enctype="multipart/form-data">

    <!-- SECTION 1: DATA DIRI -->
    <div class="profil-section">
        <h3>Data Diri</h3>
        <div class="profil-grid">
            <div class="profil-field">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($user['nama'] ?? '') ?>" required>
            </div>
            <div class="profil-field">
                <label>No. Telepon</label>
                <input type="text" name="telepon" value="<?= htmlspecialchars($user['telepon'] ?? '') ?>" placeholder="08xxxxxxxxxx">
            </div>
            <div class="profil-field">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="<?= $user['tanggal_lahir'] ?? '' ?>">
            </div>
            <div class="profil-field">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" <?php if(($user['jenis_kelamin'] ?? '')=='Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                    <option value="Perempuan" <?php if(($user['jenis_kelamin'] ?? '')=='Perempuan') echo 'selected'; ?>>Perempuan</option>
                </select>
            </div>
            <div class="profil-field full-width">
                <label>Alamat</label>
                <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- SECTION 2: KTP -->
    <div class="profil-section">
        <h3>Kartu Tanda Penduduk (KTP)</h3>
        <div class="profil-grid">
            <div class="profil-field">
                <label>Nomor KTP (NIK)</label>
                <input type="text" name="no_ktp" value="<?= htmlspecialchars($user['no_ktp'] ?? '') ?>" placeholder="16 digit NIK" maxlength="16">
            </div>
            <div class="profil-field">
                <label>Status</label>
                <?php if(!empty($user['foto_ktp'])){ ?>
                    <span class="doc-status uploaded">Sudah Diunggah</span>
                <?php }else{ ?>
                    <span class="doc-status missing">Belum Diunggah</span>
                <?php } ?>
            </div>
            <div class="profil-field full-width">
                <label>Upload Foto KTP</label>
                <div class="doc-upload-area">
                    <p style="margin-bottom:8px;color:#999;">Pilih file foto KTP</p>
                    <input type="file" name="foto_ktp" accept="image/*">
                </div>
                <?php if(!empty($user['foto_ktp'])){ ?>
                <div class="doc-preview">
                    <p style="font-size:13px;color:#666;margin-bottom:6px;">Foto KTP saat ini:</p>
                    <img src="assets/img/profil/<?= $user['foto_ktp'] ?>" alt="KTP">
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- SECTION 3: SIM -->
    <div class="profil-section">
        <h3>Surat Izin Mengemudi (SIM)</h3>
        <div class="profil-grid">
            <div class="profil-field">
                <label>Nomor SIM</label>
                <input type="text" name="no_sim" value="<?= htmlspecialchars($user['no_sim'] ?? '') ?>" placeholder="Nomor SIM">
            </div>
            <div class="profil-field">
                <label>Status</label>
                <?php if(!empty($user['foto_sim'])){ ?>
                    <span class="doc-status uploaded">Sudah Diunggah</span>
                <?php }else{ ?>
                    <span class="doc-status missing">Belum Diunggah</span>
                <?php } ?>
            </div>
            <div class="profil-field full-width">
                <label>Upload Foto SIM</label>
                <div class="doc-upload-area">
                    <p style="margin-bottom:8px;color:#999;">Pilih file foto SIM</p>
                    <input type="file" name="foto_sim" accept="image/*">
                </div>
                <?php if(!empty($user['foto_sim'])){ ?>
                <div class="doc-preview">
                    <p style="font-size:13px;color:#666;margin-bottom:6px;">Foto SIM saat ini:</p>
                    <img src="assets/img/profil/<?= $user['foto_sim'] ?>" alt="SIM">
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- SUBMIT -->
    <button type="submit" name="simpan" class="btn-submit" style="width:100%;padding:16px;font-size:16px;">
        Simpan Profil
    </button>

    </form>

</div>
</div>

<script>
function toggleNav(){
    document.getElementById('navRight').classList.toggle('active');
}
</script>

</body>
</html>
