<?php
session_start();

require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user untuk navbar profil
$queryUser = $koneksi->prepare("SELECT * FROM users WHERE id = ?");
$queryUser->execute([$user_id]);
$user = $queryUser->fetch(PDO::FETCH_ASSOC);

// Query asli
$query = $koneksi->prepare("
    SELECT bookings.*, ps.kode_ps, ps.jenis_ps
    FROM bookings
    JOIN ps ON bookings.ps_id = ps.id
    WHERE bookings.user_id = ?
    ORDER BY bookings.tanggal DESC, bookings.jam_mulai DESC
");

$query->execute([$user_id]);
$bookings = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya - PlayZone Rental</title>
    <link rel="stylesheet" href="style.css?v=9">
</head>

<body class="riwayat-page">

    <!-- NAVBAR SOLID CUSTOMER -->
    <nav class="navbar-solid">
        <div class="logo">
            <span class="logo-icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="6" width="20" height="12" rx="4"></rect>
                    <line x1="6" y1="12" x2="10" y2="12"></line>
                    <line x1="8" y1="10" x2="8" y2="14"></line>
                    <circle cx="15" cy="11" r="1"></circle>
                    <circle cx="18" cy="13" r="1"></circle>
                </svg>
            </span>
            <span>PlayZone <span class="text-blue">Rental</span></span>
        </div>

        <div class="nav-menu">
            <a href="index.php">
                <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                <span>Home</span>
            </a>
            <a href="index.php#daftar-ps">
                <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="6" width="20" height="12" rx="4"></rect>
                    <line x1="6" y1="12" x2="10" y2="12"></line>
                    <line x1="8" y1="10" x2="8" y2="14"></line>
                    <circle cx="15" cy="11" r="1"></circle>
                    <circle cx="18" cy="13" r="1"></circle>
                </svg>
                <span>Booking</span>
            </a>
            <a href="booking_saya.php" class="active">
                <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                    <path d="M9 16l2 2 4-4"></path>
                </svg>
                <span>Booking Saya</span>
            </a>
            <a href="riwayat.php">
                <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>Riwayat</span>
            </a>
        </div>

        <details class="profile-dropdown">
            <summary class="profile-button">
                <?php if (!empty($user['foto_profil'])): ?>
                    <img src="../uploads/<?= $user['foto_profil'] ?>" alt="Foto Profil" class="profile-avatar">
                <?php else: ?>
                    <div class="profile-avatar profile-initial">
                        <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                    </div>
                <?php endif; ?>

                <span><?= $user['nama'] ?? 'Customer' ?></span>
            </summary>

            <div class="profile-menu">
                <a href="profil.php">
                    <svg class="nav-svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Profil</span>
                </a>
                <a href="logout.php">
                    <svg class="nav-svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Logout</span>
                </a>
            </div>
        </details>
    </nav>

    <!-- KONTEN UTAMA BOOKING SAYA -->
    <main class="riwayat-wrapper">
        <div class="riwayat-header">
            <div class="header-text">
                <h1>Booking <span class="text-blue">Saya</span></h1>
                <p>Pantau jadwal sewa PlayStation aktif dan status konfirmasi booking kamu.</p>
                <div class="header-line"></div>
            </div>
        </div>

        <?php if (empty($bookings)) : ?>
            <div class="empty-state">
                <h3>Belum Ada Booking</h3>
                <p>Kamu belum memiliki jadwal booking PlayStation saat ini.</p>
                <a href="index.php#daftar-ps" class="btn-booking">Booking Sekarang</a>
            </div>
        <?php else : ?>
            <div class="riwayat-list">
                <?php foreach ($bookings as $booking) : 
                    $statusLower = strtolower($booking['status']);
                    if ($statusLower === 'menunggu') {
                        $badgeClass = 'badge-menunggu';
                    } elseif ($statusLower === 'disetujui' || $statusLower === 'berlangsung' || $statusLower === 'aktif') {
                        $badgeClass = 'badge-aktif';
                    } elseif ($statusLower === 'selesai') {
                        $badgeClass = 'badge-selesai';
                    } else {
                        $badgeClass = 'badge-batal';
                    }
                ?>
                    <div class="riwayat-card">
                        <!-- Kolom 1: Info Unit PS -->
                        <div class="col-unit">
                            <div class="console-badge">
                                <?= htmlspecialchars($booking['jenis_ps']) ?>
                            </div>
                            <div class="unit-detail">
                                <h3><?= htmlspecialchars($booking['kode_ps']) ?></h3>
                                <span class="unit-sub"><?= htmlspecialchars($booking['jenis_ps']) ?> Console</span>
                            </div>
                        </div>

                        <!-- Kolom 2: Tanggal & Jam Main -->
                        <div class="col-schedule">
                            <span class="label-muted">Tanggal & Jam</span>
                            <p class="value-bold">
                                <?= !empty($booking['tanggal']) ? date('d M Y', strtotime($booking['tanggal'])) : '-' ?>
                            </p>
                            <span class="time-sub">
                                <?= substr($booking['jam_mulai'], 0, 5) ?> - <?= substr($booking['jam_selesai'], 0, 5) ?> WIB
                            </span>
                        </div>

                        <!-- Kolom 3: Durasi -->
                        <div class="col-duration">
                            <span class="label-muted">Durasi</span>
                            <p class="value-bold"><?= $booking['durasi'] ?> Jam</p>
                        </div>

                        <!-- Kolom 4: Total Harga -->
                        <div class="col-price">
                            <span class="label-muted">Total Bayar</span>
                            <p class="price-bold">Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?></p>
                        </div>

                       <!-- Kolom 5: Status & Tombol Bayar / Batalkan -->
                        <div class="col-action">
                            <span class="status-badge <?= $badgeClass ?>">
                                <?= ucfirst($booking['status']) ?>
                            </span>

                            <?php if ($booking['status'] === 'menunggu') : 
                                $cekBayar = $koneksi->prepare("SELECT id FROM payments WHERE booking_id = ?");
                                $cekBayar->execute([$booking['id']]);
                                $sudahBayar = $cekBayar->fetch(PDO::FETCH_ASSOC);
                            ?>
                                <?php if (!$sudahBayar) : ?>
                                    <a href="bayar.php?booking_id=<?= $booking['id'] ?>" class="btn-rebook">
                                        Bayar Sekarang
                                    </a>
                                <?php else : ?>
                                    <span class="status-badge badge-aktif">Bukti Terkirim</span>
                                <?php endif; ?>

                                <a href="cancel_booking.php?booking_id=<?= $booking['id'] ?>" 
                                   class="btn-cancel-neon"
                                   onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                                    Batalkan
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>