<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$booking_id = $_GET['id'];

$query = $koneksi->prepare("
    SELECT *
    FROM bookings
    WHERE id = ?
");

$query->execute([$booking_id]);
$booking = $query->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];

    $update = $koneksi->prepare("
        UPDATE bookings
        SET status = ?
        WHERE id = ?
    ");

    $update->execute([
        $status,
        $booking_id
    ]);

    header('Location: booking.php');
    exit;
}

$statusLower = strtolower($booking['status']);
if (in_array($statusLower, ['selesai', 'dikonfirmasi', 'sedang_bermain'])) {
    $badgeClass = 'badge-success';
} elseif (in_array($statusLower, ['dibatalkan', 'ditolak'])) {
    $badgeClass = 'badge-danger';
} else {
    $badgeClass = 'badge-warning';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Status Booking - PlayZone Rental</title>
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
                <a href="index.php">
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
                <a href="booking.php" class="active">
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
            <!-- HEADER HALAMAN -->
            <div class="page-header-bar">
                <div>
                    <span class="banner-pill">UPDATE RESERVASI</span>
                    <h1>Ubah <span class="text-blue">Status Booking</span></h1>
                    <p>Perbarui status pesanan sewa PlayStation pelanggan sesuai progres di lokasi.</p>
                </div>

                <a href="booking.php" class="btn-secondary-outline">← Kembali ke Daftar Booking</a>
            </div>

            <!-- KARTU FORM UBAH STATUS -->
            <div class="admin-card-box admin-form-container anim-box-up">
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label>Booking ID</label>
                        <input type="text" value="#<?= htmlspecialchars($booking['id']) ?>" readonly style="opacity: 0.75; cursor: not-allowed;">
                    </div>

                    <div class="form-group">
                        <label>Status Saat Ini</label>
                        <div>
                            <span class="status-badge <?= $badgeClass ?>">
                                <?= ucwords(str_replace('_', ' ', htmlspecialchars($booking['status']))) ?>
                            </span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status">Pilih Status Baru</label>
                        <select id="status" name="status" required>
                            <option value="menunggu" <?= $booking['status'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="dikonfirmasi" <?= $booking['status'] === 'dikonfirmasi' ? 'selected' : '' ?>>Dikonfirmasi</option>
                            <option value="sedang_bermain" <?= $booking['status'] === 'sedang_bermain' ? 'selected' : '' ?>>Sedang Bermain</option>
                            <option value="selesai" <?= $booking['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="dibatalkan" <?= $booking['status'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                            <option value="ditolak" <?= $booking['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary-glow">Simpan Status</button>
                        <a href="booking.php" class="btn-secondary-outline">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>