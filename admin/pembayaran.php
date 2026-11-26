<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$query = $koneksi->query("
    SELECT
        payments.*,
        bookings.tanggal,
        bookings.jam_mulai,
        bookings.jam_selesai,
        bookings.total_harga,
        bookings.status AS booking_status,
        users.nama,
        ps.kode_ps
    FROM payments
    JOIN bookings ON payments.booking_id = bookings.id
    JOIN users ON bookings.user_id = users.id
    JOIN ps ON bookings.ps_id = ps.id
    ORDER BY payments.tanggal_bayar DESC
");

$payments = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - PlayZone Rental</title>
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
                <a href="pembayaran.php" class="active">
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
                    <span class="banner-pill">VERIFIKASI TRANSAKSI</span>
                    <h1>Kelola <span class="text-blue">Pembayaran</span></h1>
                    <p>Periksa bukti transfer dari pelanggan dan lakukan verifikasi terima atau tolak pembayaran.</p>
                </div>
            </div>

            <!-- TABEL DATA PEMBAYARAN -->
            <div class="admin-card-box anim-box-up">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nama Customer</th>
                                <th>Unit PS</th>
                                <th>Tanggal & Jam</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Bukti Bayar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($payments)) : ?>
                                <tr>
                                    <td colspan="8" class="empty-table-msg">Belum ada data pembayaran yang masuk.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($payments as $payment) : 
                                    $isCancelled = (strtolower($payment['booking_status']) === 'dibatalkan' || strtolower($payment['status']) === 'dibatalkan');
                                    $statusTampil = $isCancelled ? 'Dibatalkan' : ucfirst($payment['status']);
                                    $statusLower = strtolower($statusTampil);

                                    if (in_array($statusLower, ['diterima', 'lunas', 'berhasil', 'terima'])) {
                                        $badgeClass = 'badge-success';
                                    } elseif (in_array($statusLower, ['ditolak', 'tolak', 'gagal', 'dibatalkan'])) {
                                        $badgeClass = 'badge-danger';
                                    } else {
                                        $badgeClass = 'badge-warning';
                                    }
                                ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($payment['nama']) ?></strong></td>
                                        <td>
                                            <span class="console-chip"><?= htmlspecialchars($payment['kode_ps']) ?></span>
                                        </td>
                                        <td>
                                            <div><?= htmlspecialchars($payment['tanggal']) ?></div>
                                            <small class="text-muted-time">
                                                <?= substr(htmlspecialchars($payment['jam_mulai']), 0, 5) ?> - 
                                                <?= substr(htmlspecialchars($payment['jam_selesai']), 0, 5) ?>
                                            </small>
                                        </td>
                                        <td><strong>Rp <?= number_format($payment['total_harga'], 0, ',', '.') ?></strong></td>
                                        <td><?= ucfirst(htmlspecialchars($payment['metode'])) ?></td>
                                        <td>
                                            <?php if (!empty($payment['bukti_pembayaran']) && $payment['bukti_pembayaran'] !== '-') : ?>
                                                <a href="../uploads/<?= htmlspecialchars($payment['bukti_pembayaran']) ?>" target="_blank" title="Klik untuk perbesar bukti">
                                                    <img
                                                        src="../uploads/<?= htmlspecialchars($payment['bukti_pembayaran']) ?>"
                                                        alt="Bukti Pembayaran"
                                                        class="payment-proof-thumb"
                                                    >
                                                </a>
                                            <?php else : ?>
                                                <span class="text-muted-time">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge <?= $badgeClass ?>">
                                                <?= htmlspecialchars($statusTampil) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($isCancelled) : ?>
                                                <span class="text-muted-time">Dibatalkan Customer</span>
                                            <?php elseif ($payment['status'] === 'menunggu') : ?>
                                                <div class="action-btn-group">
                                                    <a href="verifikasi_pembayaran.php?id=<?= $payment['id'] ?>&aksi=terima" class="btn-action-approve">
                                                        Terima
                                                    </a>
                                                    <a href="verifikasi_pembayaran.php?id=<?= $payment['id'] ?>&aksi=tolak" class="btn-action-reject">
                                                        Tolak
                                                    </a>
                                                </div>
                                            <?php else : ?>
                                                <span class="text-verified-done">Terverifikasi</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>