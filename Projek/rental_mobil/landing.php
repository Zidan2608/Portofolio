<?php
session_start();
include "config/koneksi.php";

// If already logged in, redirect to home
if(isset($_SESSION['role'])){
    if($_SESSION['role'] == "admin"){
        header("location:admin/dashboard.php");
    } else {
        header("location:index.php");
    }
    exit;
}

// Get featured cars (available cars)
$cars = $conn->query("SELECT * FROM mobil WHERE status='Tersedia' LIMIT 6");

// Get stats
$total_mobil = $conn->query("SELECT * FROM mobil")->num_rows;
$total_user = $conn->query("SELECT * FROM users")->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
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
<title>Rental Mobil - Sewa Mobil Mudah & Terpercaya</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ===============================
   LANDING PAGE STYLES
=============================== */
.landing-page {
    min-height: 100vh;
}

/* Hero Section */
.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(10, 10, 15, 0.95) 0%, rgba(18, 18, 26, 0.9) 100%);
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        radial-gradient(circle at 20% 50%, rgba(48, 209, 88, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 30%, rgba(0, 240, 255, 0.1) 0%, transparent 40%);
    z-index: 0;
}

.hero-content {
    text-align: center;
    z-index: 1;
    max-width: 800px;
    padding: 40px;
}

.hero-badge {
    display: inline-block;
    background: rgba(48, 209, 88, 0.15);
    border: 1px solid rgba(48, 209, 88, 0.3);
    color: #30d158;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(48, 209, 88, 0.4); }
    50% { box-shadow: 0 0 0 15px rgba(48, 209, 88, 0); }
}

.hero h1 {
    font-size: 56px;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
}

.hero h1 .highlight {
    background: linear-gradient(135deg, #30d158, #00f0ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero p {
    font-size: 20px;
    color: #8e8e93;
    margin-bottom: 40px;
    line-height: 1.7;
}

.hero-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-hero {
    padding: 16px 32px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.btn-hero-primary {
    background: linear-gradient(135deg, #30d158, #34c759);
    color: white;
    box-shadow: 0 4px 20px rgba(48, 209, 88, 0.4);
}

.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(48, 209, 88, 0.5);
}

.btn-hero-secondary {
    background: rgba(255, 255, 255, 0.05);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

.btn-hero-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(48, 209, 88, 0.5);
}

/* Stats Bar */
.stats-bar {
    display: flex;
    justify-content: center;
    gap: 60px;
    padding: 40px 20px;
    background: rgba(18, 18, 26, 0.5);
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 36px;
    font-weight: 800;
    background: linear-gradient(135deg, #30d158, #00f0ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-label {
    font-size: 14px;
    color: #8e8e93;
    margin-top: 4px;
}

/* Features Section */
.features {
    padding: 100px 20px;
    background: var(--bg-primary);
}

.section-title {
    text-align: center;
    margin-bottom: 60px;
}

.section-title h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 16px;
    color: var(--text-primary);
}

.section-title p {
    font-size: 18px;
    color: var(--text-secondary);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.feature-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 20px;
    padding: 40px 30px;
    text-align: center;
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-8px);
    border-color: rgba(48, 209, 88, 0.4);
    box-shadow: 0 20px 40px rgba(48, 209, 88, 0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    font-size: 32px;
}

.feature-icon.green {
    background: rgba(48, 209, 88, 0.15);
    color: #30d158;
}

.feature-icon.cyan {
    background: rgba(0, 240, 255, 0.15);
    color: #00f0ff;
}

.feature-icon.purple {
    background: rgba(191, 90, 242, 0.15);
    color: #bf5af2;
}

.feature-card h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 12px;
    color: var(--text-primary);
}

.feature-card p {
    font-size: 15px;
    color: var(--text-secondary);
    line-height: 1.7;
}

/* Cars Section */
.cars-section {
    padding: 100px 20px;
    background: var(--bg-secondary);
}

.cars-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.car-card-landing {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.car-card-landing:hover {
    transform: translateY(-8px);
    border-color: rgba(48, 209, 88, 0.4);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.car-card-landing img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.car-card-content {
    padding: 24px;
}

.car-card-content h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 8px;
    color: var(--text-primary);
}

.car-card-content .specs {
    display: flex;
    gap: 16px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.car-card-content .specs span {
    font-size: 13px;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 6px;
}

.car-card-content .price {
    font-size: 24px;
    font-weight: 700;
    color: #30d158;
    margin-bottom: 16px;
}

.car-card-content .price span {
    font-size: 14px;
    font-weight: 400;
    color: var(--text-secondary);
}

/* CTA Section */
.cta-section {
    padding: 100px 20px;
    background: linear-gradient(135deg, rgba(48, 209, 88, 0.1) 0%, rgba(0, 240, 255, 0.05) 100%);
    text-align: center;
    border-top: 1px solid rgba(48, 209, 88, 0.2);
    border-bottom: 1px solid rgba(48, 209, 88, 0.2);
}

.cta-section h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 16px;
    color: var(--text-primary);
}

.cta-section p {
    font-size: 18px;
    color: var(--text-secondary);
    margin-bottom: 32px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

/* Footer */
.footer {
    padding: 60px 20px 30px;
    background: var(--bg-secondary);
    border-top: 1px solid var(--border-color);
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
}

.footer-brand h3 {
    font-size: 24px;
    font-weight: 700;
    background: linear-gradient(135deg, #30d158, #00f0ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 16px;
}

.footer-brand p {
    color: var(--text-secondary);
    font-size: 15px;
    line-height: 1.7;
}

.footer-links h4 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 16px;
}

.footer-links a {
    display: block;
    color: var(--text-secondary);
    text-decoration: none;
    padding: 8px 0;
    font-size: 14px;
    transition: color 0.2s;
}

.footer-links a:hover {
    color: #30d158;
}

.footer-bottom {
    max-width: 1200px;
    margin: 40px auto 0;
    padding-top: 30px;
    border-top: 1px solid var(--border-color);
    text-align: center;
    color: var(--text-muted);
    font-size: 14px;
}

/* Theme Toggle */
.theme-toggle-landing {
    position: fixed;
    top: 24px;
    right: 24px;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 50px;
    width: 50px;
    height: 50px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    z-index: 1001;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    margin-top: 60px;
}

.theme-toggle-landing:hover {
    border-color: #30d158;
    transform: scale(1.1) rotate(15deg);
    box-shadow: 0 6px 25px rgba(48, 209, 88, 0.3);
}

/* Navbar Transparent */
.navbar-landing {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 60px;
    z-index: 999;
    background: transparent;
}

.navbar-landing .logo {
    font-size: 24px;
    font-weight: 800;
    background: linear-gradient(135deg, #30d158, #34c759);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.navbar-landing .nav-buttons {
    display: flex;
    gap: 12px;
}

.navbar-landing .btn-nav {
    padding: 10px 24px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-nav-login {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.btn-nav-login:hover {
    background: rgba(255, 255, 255, 0.2);
}

.btn-nav-register {
    background: linear-gradient(135deg, #30d158, #34c759);
    color: white;
}

.btn-nav-register:hover {
    box-shadow: 0 4px 20px rgba(48, 209, 88, 0.4);
}

/* Responsive */
@media (max-width: 768px) {
    .hero h1 { font-size: 36px; }
    .hero p { font-size: 16px; }
    .hero-buttons { flex-direction: column; }
    .hero-buttons .btn-hero { width: 100%; justify-content: center; }
    .stats-bar { flex-direction: column; gap: 30px; }
    .navbar-landing { padding: 15px 20px; }
    .navbar-landing .nav-buttons { display: none; }
    .section-title h2 { font-size: 28px; }
}
</style>
</head>
<body>

<!-- Theme Toggle -->
<button class="theme-toggle-landing" onclick="toggleTheme()" title="Ganti Tema">
    <span id="theme-icon">🌙</span>
</button>

<!-- Navbar -->
<nav class="navbar-landing">
    <div class="logo">Rental Mobil</div>
    <div class="nav-buttons">
        <a href="login.php" class="btn-nav btn-nav-login">Login</a>
        <a href="register.php" class="btn-nav btn-nav-register">Daftar</a>
    </div>
</nav>

<div class="landing-page">

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">Layanan Rental Mobil #1</div>
            <h1>
                Sewa Mobil <span class="highlight">Mudah & Terpercaya</span>
            </h1>
            <p>
                Nikmati kemudahan rental mobil untuk berbagai kebutuhan Anda.
                Armada terawat, harga transparan, dan layanan 24/7 siap membantu Anda.
            </p>
            <div class="hero-buttons">
                <a href="register.php" class="btn-hero btn-hero-primary">
                    <i class="fas fa-rocket"></i> Mulai Sewa Sekarang
                </a>
                <a href="login.php" class="btn-hero btn-hero-secondary">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-number"><?php echo $total_mobil; ?></div>
            <div class="stat-label">Unit Mobil</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $total_user; ?></div>
            <div class="stat-label">Pelanggan Puas</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Layanan Siap</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Terpercaya</div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="features">
        <div class="section-title">
            <h2>Kenapa Memilih Kami?</h2>
            <p>Kami menyediakan layanan rental mobil terbaik untuk pengalaman berkendara Anda</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon green">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Armada Terawat</h3>
                <p>Semua mobil kami dirawat secara berkala untuk menjamin keamanan dan kenyamanan Anda selama perjalanan.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon cyan">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3>Harga Transparan</h3>
                <p>Tanpa biaya tersembunyi. Harga yang Anda lihat adalah harga yang Anda bayar.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon purple">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Support 24/7</h3>
                <p>Tim support kami siap membantu Anda kapan saja, siang atau malam, 7 hari seminggu.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon green">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3>Proses Cepat</h3>
                <p>Penyewaan mudah dan cepat. Dalam hitungan menit, mobil sudah bisa Anda kendarai.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon cyan">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Drop & Pick Up</h3>
                <p>Layanan antar jemput mobil ke lokasi Anda. Hemat waktu dan lebih praktis.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon purple">
                    <i class="fas fa-tags"></i>
                </div>
                <h3>Promo Menarik</h3>
                <p>Dapatkan promo dan diskon menarik setiap bulannya. Jangan lewatkan!</p>
            </div>
        </div>
    </section>

    <!-- Cars Section -->
    <section class="cars-section">
        <div class="section-title">
            <h2>Mobil Tersedia</h2>
            <p>Pilih mobil yang sesuai dengan kebutuhan Anda</p>
        </div>

        <div class="cars-grid">
            <?php if($cars->num_rows > 0): ?>
                <?php while($car = $cars->fetch_assoc()): ?>
                <div class="car-card-landing">
                    <img src="assets/img/<?php echo htmlspecialchars($car['gambar']); ?>" alt="<?php echo htmlspecialchars($car['nama_mobil']); ?>">
                    <div class="car-card-content">
                        <h3><?php echo htmlspecialchars($car['nama_mobil']); ?></h3>
                        <div class="specs">
                            <span><i class="fas fa-cog"></i> <?php echo htmlspecialchars($car['transmisi'] ?? 'Manual'); ?></span>
                            <span><i class="fas fa-users"></i> <?php echo htmlspecialchars($car['kursi'] ?? '4'); ?> Orang</span>
                            <span><i class="fas fa-gas-pump"></i> <?php echo htmlspecialchars($car['bahan_bakar'] ?? 'Bensin'); ?></span>
                        </div>
                        <div class="price">
                            Rp <?php echo number_format($car['harga']); ?> <span>/ hari</span>
                        </div>
                        <a href="register.php" class="btn-hero btn-hero-primary" style="width:100%;justify-content:center;padding:12px;">
                            Sewa Sekarang
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1/-1;">
                    <p>Belum ada mobil tersedia saat ini.<br>Silakan hubungi kami untuk informasi lebih lanjut.</p>
                </div>
            <?php endif; ?>
        </div>

        <div style="text-align:center;margin-top:40px;">
            <a href="register.php" class="btn-hero btn-hero-primary" style="display:inline-flex;">
                Lihat Semua Mobil <i class="fas fa-arrow-right" style="margin-left:8px;"></i>
            </a>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Siap Memulai Perjalanan Anda?</h2>
        <p>Daftar sekarang dan nikmati kemudahan sewa mobil bersama kami. Proses cepat, armada terawat, dan harga terbaik!</p>
        <a href="register.php" class="btn-hero btn-hero-primary" style="display:inline-flex;">
            <i class="fas fa-rocket"></i> Daftar Sekarang
        </a>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <h3>Rental Mobil</h3>
                <p>Layanan rental mobil terpercaya dengan armada terawat dan harga transparan. Melayani kebutuhan transportasi Anda sejak 2020.</p>
            </div>

            <div class="footer-links">
                <h4>Layanan</h4>
                <a href="#">Sewa Harian</a>
                <a href="#">Sewa Mingguan</a>
                <a href="#">Drop & Pick Up</a>
                <a href="#">Tour & Travel</a>
            </div>

            <div class="footer-links">
                <h4>Perusahaan</h4>
                <a href="#">Tentang Kami</a>
                <a href="#">Hubungi Kami</a>
                <a href="#">Karir</a>
                <a href="#">Blog</a>
            </div>

            <div class="footer-links">
                <h4>Kontak</h4>
                <a href="#"><i class="fas fa-phone"></i> 0812-3456-7890</a>
                <a href="#"><i class="fas fa-envelope"></i> info@rentalmobil.com</a>
                <a href="#"><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</a>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> Rental Mobil. All rights reserved.
        </div>
    </footer>

</div>

<script>
// Theme Toggle
function toggleTheme(){
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    document.getElementById('theme-icon').textContent = newTheme === 'light' ? '🌙' : '☀️';
}

// Load saved theme
document.addEventListener('DOMContentLoaded', function(){
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    document.getElementById('theme-icon').textContent = savedTheme === 'light' ? '🌙' : '☀️';
});
</script>

</body>
</html>