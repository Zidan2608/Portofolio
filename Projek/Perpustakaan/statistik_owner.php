<?php
/**
 * =====================================================
 * STATISTIK OWNER - PERPUSTAKAAN
 * File ini hanya berisi QUERY & DATA
 * Dipanggil oleh dashboard_owner.php
 * =====================================================
 */

if (!isset($koneksi)) {
    die("Akses langsung tidak diperbolehkan");
}

/* =====================================================
   1. STATISTIK UMUM
===================================================== */

// Total buku
$q_total_buku = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_buku FROM buku"
);
$data_total_buku = mysqli_fetch_assoc($q_total_buku);

// Total member
$q_total_member = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_member 
     FROM users 
     WHERE role = 'member'"
);
$data_total_member = mysqli_fetch_assoc($q_total_member);

// Total peminjaman
$q_total_peminjaman = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_peminjaman 
     FROM peminjaman"
);
$data_total_peminjaman = mysqli_fetch_assoc($q_total_peminjaman);

// Peminjaman aktif
$q_peminjaman_aktif = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS peminjaman_aktif
     FROM peminjaman
     WHERE status = 'dipinjam'"
);
$data_peminjaman_aktif = mysqli_fetch_assoc($q_peminjaman_aktif);

// Peminjaman selesai
$q_peminjaman_selesai = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS peminjaman_selesai
     FROM peminjaman
     WHERE status = 'dikembalikan'"
);
$data_peminjaman_selesai = mysqli_fetch_assoc($q_peminjaman_selesai);

/* =====================================================
   2. STATISTIK PER HARI (7 hari terakhir)
===================================================== */

$q_peminjaman_harian = mysqli_query(
    $koneksi,
    "SELECT 
        DATE(tanggal_pinjam) AS tanggal,
        COUNT(*) AS total
     FROM peminjaman
     WHERE tanggal_pinjam >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
     GROUP BY DATE(tanggal_pinjam)
     ORDER BY tanggal ASC"
);

/* =====================================================
   3. STATISTIK PER MINGGU (8 minggu terakhir)
===================================================== */

$q_peminjaman_mingguan = mysqli_query(
    $koneksi,
    "SELECT 
        YEAR(tanggal_pinjam) AS tahun,
        WEEK(tanggal_pinjam, 1) AS minggu,
        COUNT(*) AS total
     FROM peminjaman
     WHERE tanggal_pinjam >= DATE_SUB(CURDATE(), INTERVAL 8 WEEK)
     GROUP BY tahun, minggu
     ORDER BY tahun, minggu ASC"
);

/* =====================================================
   4. STATISTIK PER BULAN (tahun berjalan)
===================================================== */

$q_peminjaman_bulanan = mysqli_query(
    $koneksi,
    "SELECT 
        MONTH(tanggal_pinjam) AS bulan,
        COUNT(*) AS total
     FROM peminjaman
     WHERE YEAR(tanggal_pinjam) = YEAR(CURDATE())
     GROUP BY MONTH(tanggal_pinjam)
     ORDER BY bulan ASC"
);

/* =====================================================
   5. DETAIL PEMINJAMAN + NAMA MEMBER
===================================================== */

$q_detail_peminjaman = mysqli_query(
    $koneksi,
    "SELECT 
        p.id_peminjaman,
        u.username AS nama_member,
        b.judul,
        p.tanggal_pinjam,
        p.status
     FROM peminjaman p
     JOIN users u ON p.id_user = u.id_user
     JOIN buku b ON p.id_buku = b.id_buku
     ORDER BY p.tanggal_pinjam DESC"
);

/* =====================================================
   6. MEMBER PALING AKTIF MEMINJAM
===================================================== */

$q_member_teraktif = mysqli_query(
    $koneksi,
    "SELECT 
        u.username,
        COUNT(p.id_peminjaman) AS total_pinjam
     FROM peminjaman p
     JOIN users u ON p.id_user = u.id_user
     GROUP BY p.id_user
     ORDER BY total_pinjam DESC
     LIMIT 5"
);

/* =====================================================
   AKHIR FILE
===================================================== */
