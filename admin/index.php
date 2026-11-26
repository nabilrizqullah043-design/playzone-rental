<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$queryPS = $koneksi->query("SELECT COUNT(*) AS total FROM ps");
$totalPS = $queryPS->fetch(PDO::FETCH_ASSOC)['total'];

$queryBooking = $koneksi->query("SELECT COUNT(*) AS total FROM bookings");
$totalBooking = $queryBooking->fetch(PDO::FETCH_ASSOC)['total'];

$queryPayment = $koneksi->query("SELECT COUNT(*) AS total FROM payments WHERE status = 'menunggu'");
$totalPayment = $queryPayment->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PlayZone Rental</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>

<body>

    <div class="admin-layout">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                PlayZone <span class="text-blue">Rental</span>
                <span class="admin-badge">ADMIN PANEL</span>
            </div>

            <nav class="sidebar-menu">
                <a href="index.php" class="active">
                    <svg class="menu-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="ps.php">
                    <svg class="menu-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="6" width="20" height="12" rx="4"></rect>
                        <line x1="6" y1="12" x2="10" y2="12"></line>
                        <line x1="8" y1="10" x2="8" y2="14"></line>
                        <circle cx="15" cy="11" r="1"></circle>
                        <circle cx="18" cy="13" r="1"></circle>
                    </svg>
                    <span>Kelola PS</span>
                </a>
                <a href="booking.php">
                    <svg class="menu-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                        <path d="M9 16l2 2 4-4"></path>
                    </svg>
                    <span>Kelola Booking</span>
                </a>
                <a href="pembayaran.php">
                    <svg class="menu-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <line x1="2" y1="10" x2="22" y2="10"></line>
                        <line x1="6" y1="15" x2="10" y2="15"></line>
                    </svg>
                    <span>Kelola Pembayaran</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="logout.php" class="btn-logout">
                    <svg class="menu-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="admin-main">
            <!-- BANNER SAPAAN ADMIN -->
            <header class="admin-welcome-banner">
                <div class="banner-text">
                    <span class="banner-pill">CONTROL CENTER</span>
                    <h1>Selamat Datang, <span class="text-blue"><?= htmlspecialchars($_SESSION['nama']) ?>!</span></h1>
                    <p>Pantau ketersediaan unit PlayStation, kelola jadwal booking pelanggan, dan verifikasi pembayaran dalam satu layar.</p>
                </div>
            </header>

            <!-- KARTU STATISTIK RINGKAS -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Total Unit PS</span>
                        <span class="stat-tag tag-blue">INVENTARIS</span>
                    </div>
                    <div class="stat-value"><?= $totalPS ?></div>
                    <a href="ps.php" class="stat-link">Kelola Unit PS →</a>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Total Booking</span>
                        <span class="stat-tag tag-cyan">RESERVASI</span>
                    </div>
                    <div class="stat-value"><?= $totalBooking ?></div>
                    <a href="booking.php" class="stat-link">Lihat Semua Booking →</a>
                </div>

                <div class="stat-card highlight-warning">
                    <div class="stat-header">
                        <span class="stat-label">Pembayaran Menunggu</span>
                        <span class="stat-tag tag-amber">PERLU VERIFIKASI</span>
                    </div>
                    <div class="stat-value"><?= $totalPayment ?></div>
                    <a href="pembayaran.php" class="stat-link">Cek Pembayaran →</a>
                </div>
            </section>

            <!-- AKSES CEPAT MENU ADMIN -->
            <section class="quick-actions-section">
                <h2 class="section-heading">Akses <span class="text-blue">Cepat</span></h2>
                <div class="quick-grid">
                    <a href="ps.php" class="quick-card">
                        <h3>Kelola Data PS</h3>
                        <p>Tambah unit konsol baru, ubah harga sewa per jam, atau perbarui status unit.</p>
                    </a>

                    <a href="booking.php" class="quick-card">
                        <h3>Kelola Booking</h3>
                        <p>Cek jadwal sewa masuk, konfirmasi pesanan, atau selesaikan sesi bermain.</p>
                    </a>

                    <a href="pembayaran.php" class="quick-card">
                        <h3>Verifikasi Pembayaran</h3>
                        <p>Periksa bukti transfer customer dan ubah status pembayaran menjadi lunas.</p>
                    </a>
                </div>
            </section>
        </main>
    </div>

</body>
</html>