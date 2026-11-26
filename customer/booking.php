<?php
session_start();

require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../login.php');
    exit;
}

// Ambil data user untuk navbar profil
$queryUser = $koneksi->prepare("SELECT * FROM users WHERE id = ?");
$queryUser->execute([$_SESSION['user_id']]);
$user = $queryUser->fetch(PDO::FETCH_ASSOC);

if (!isset($_GET['ps_id'])) {
    header('Location: index.php');
    exit;
}

$ps_id = $_GET['ps_id'];

$query = $koneksi->prepare("SELECT * FROM ps WHERE id = ?");
$query->execute([$ps_id]);

$ps = $query->fetch(PDO::FETCH_ASSOC);

if (!$ps) {
    die("PS tidak ditemukan.");
}

$bentrok = false;
$jadwalTersedia = false;
$success = isset($_GET['success']) && $_GET['success'] == 1;

// Pre-fill jika user klik tombol "← Ubah Jadwal"
$tanggal = $_GET['tanggal'] ?? '';
$jam_mulai = $_GET['jam_mulai'] ?? '';
$durasi = $_GET['durasi'] ?? '';

if ($success && isset($_GET['booking_id'])) {

    $booking_id = $_GET['booking_id'];

    $queryBooking = $koneksi->prepare("
        SELECT *
        FROM bookings
        WHERE id = ?
        AND user_id = ?
    ");

    $queryBooking->execute([
        $booking_id,
        $_SESSION['user_id']
    ]);

    $booking = $queryBooking->fetch(PDO::FETCH_ASSOC);

    if ($booking) {
        $tanggal = $booking['tanggal'];
        $jam_mulai = $booking['jam_mulai'];
        $durasi = $booking['durasi'];
        $jam_selesai = $booking['jam_selesai'];
        $total_harga = $booking['total_harga'];
        $status = $booking['status'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $durasi = $_POST['durasi'];

    $jam_selesai = date(
        'H:i',
        strtotime($jam_mulai . " + $durasi hours")
    );

    $cek = $koneksi->prepare("
        SELECT id
        FROM bookings
        WHERE ps_id = ?
        AND tanggal = ?
        AND status NOT IN ('dibatalkan', 'ditolak')
        AND jam_mulai < ?
        AND jam_selesai > ?
    ");

    $cek->execute([
        $ps_id,
        $tanggal,
        $jam_selesai,
        $jam_mulai
    ]);

    $bentrok = $cek->fetch(PDO::FETCH_ASSOC);

    if (!$bentrok) {
        $jadwalTersedia = true;
        $total_harga = $ps['harga_per_jam'] * $durasi;

        if (isset($_POST['konfirmasi'])) {

            $insert = $koneksi->prepare("
                INSERT INTO bookings
                (
                    user_id,
                    ps_id,
                    tanggal,
                    jam_mulai,
                    durasi,
                    jam_selesai,
                    total_harga,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $insert->execute([
                $_SESSION['user_id'],
                $ps_id,
                $tanggal,
                $jam_mulai,
                $durasi,
                $jam_selesai,
                $total_harga,
                'menunggu'
            ]);

            $booking_id = $koneksi->lastInsertId();

            header(
                "Location: booking.php?ps_id=$ps_id&success=1&booking_id=$booking_id"
            );

            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking <?= htmlspecialchars($ps['kode_ps']) ?> - PlayZone Rental</title>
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
            <a href="index.php#daftar-ps" class="active">
                <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="6" width="20" height="12" rx="4"></rect>
                    <line x1="6" y1="12" x2="10" y2="12"></line>
                    <line x1="8" y1="10" x2="8" y2="14"></line>
                    <circle cx="15" cy="11" r="1"></circle>
                    <circle cx="18" cy="13" r="1"></circle>
                </svg>
                <span>Booking</span>
            </a>
            <a href="booking_saya.php">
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
                    <img src="../uploads/<?= htmlspecialchars($user['foto_profil']) ?>" alt="Foto Profil" class="profile-avatar">
                <?php else: ?>
                    <div class="profile-avatar profile-initial">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                <?php endif; ?>

                <span><?= htmlspecialchars($user['nama']) ?></span>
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

    <!-- KONTEN UTAMA BOOKING -->
    <main class="booking-wrapper">
        <div class="riwayat-header">
            <div class="header-text">
                <h1>Booking <span class="text-blue"><?= htmlspecialchars($ps['kode_ps']) ?></span></h1>
                <p>Tentukan tanggal dan durasi bermain PlayStation favoritmu.</p>
                <div class="header-line"></div>
            </div>
        </div>

        <div class="booking-card">
            <!-- Info Unit PS yang Dipilih -->
            <div class="ps-summary-banner">
                <div class="ps-summary-left">
                    <h2><?= htmlspecialchars($ps['kode_ps']) ?></h2>
                    <span class="ps-summary-badge"><?= htmlspecialchars($ps['jenis_ps']) ?></span>
                </div>
                <div class="ps-summary-price">
                    <span>Tarif Sewa</span>
                    <strong>Rp<?= number_format($ps['harga_per_jam'], 0, ',', '.') ?> / jam</strong>
                </div>
            </div>

            <?php if ($success && isset($booking)) : ?>

                <!-- TAHAP 3: TAMPILAN JIKA BOOKING BERHASIL -->
                <div class="success-banner">
                    <div class="success-icon">✓</div>
                    <h2>Booking <span class="text-blue">Berhasil!</span></h2>
                    <p>Booking kamu berhasil dibuat. Silakan lanjutkan pembayaran untuk mengunci jadwal.</p>
                </div>

                <div class="receipt-grid">
                    <div class="receipt-item">
                        <span>Status</span>
                        <span class="status-pill"><?= htmlspecialchars($status) ?></span>
                    </div>
                    <div class="receipt-item">
                        <span>Tanggal Main</span>
                        <strong><?= htmlspecialchars($tanggal) ?></strong>
                    </div>
                    <div class="receipt-item">
                        <span>Jam Bermain</span>
                        <strong><?= substr($jam_mulai, 0, 5) ?> - <?= substr($jam_selesai, 0, 5) ?></strong>
                    </div>
                    <div class="receipt-item">
                        <span>Durasi</span>
                        <strong><?= htmlspecialchars($durasi) ?> Jam</strong>
                    </div>
                    <div class="receipt-item highlight-total">
                        <span>Total Harga</span>
                        <strong>Rp<?= number_format($total_harga, 0, ',', '.') ?></strong>
                    </div>
                </div>

                <div class="booking-form-actions">
                    <a href="booking_saya.php" class="btn-secondary-neon">Lihat Booking Saya</a>
                    <a href="bayar.php?booking_id=<?= htmlspecialchars($booking_id) ?>" class="btn-booking">Bayar Sekarang →</a>
                </div>

            <?php elseif ($jadwalTersedia) : ?>

                <!-- TAHAP 2: RINGKASAN & KONFIRMASI BOOKING (FORM PILIH JADWAL DISEMBUNYIKAN) -->
                <div class="detail-confirm-box" style="margin-top: 0; padding-top: 0; border-top: none;">
                    <h3>Ringkasan & <span class="text-blue">Konfirmasi Booking</span></h3>

                    <div class="receipt-grid">
                        <div class="receipt-item">
                            <span>Tanggal</span>
                            <strong><?= htmlspecialchars($tanggal) ?></strong>
                        </div>
                        <div class="receipt-item">
                            <span>Jam Mulai</span>
                            <strong><?= htmlspecialchars($jam_mulai) ?></strong>
                        </div>
                        <div class="receipt-item">
                            <span>Jam Selesai</span>
                            <strong><?= htmlspecialchars($jam_selesai) ?></strong>
                        </div>
                        <div class="receipt-item">
                            <span>Durasi</span>
                            <strong><?= htmlspecialchars($durasi) ?> Jam</strong>
                        </div>
                        <div class="receipt-item highlight-total">
                            <span>Total Harga</span>
                            <strong>Rp<?= number_format($total_harga, 0, ',', '.') ?></strong>
                        </div>
                    </div>

                    <form action="" method="POST" class="booking-form-actions">
                        <input type="hidden" name="konfirmasi" value="1">
                        <input type="hidden" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>">
                        <input type="hidden" name="jam_mulai" value="<?= htmlspecialchars($jam_mulai) ?>">
                        <input type="hidden" name="durasi" value="<?= htmlspecialchars($durasi) ?>">

                        <a href="booking.php?ps_id=<?= urlencode($ps_id) ?>&tanggal=<?= urlencode($tanggal) ?>&jam_mulai=<?= urlencode($jam_mulai) ?>&durasi=<?= urlencode($durasi) ?>" class="btn-secondary-neon">
                            ← Ubah Jadwal
                        </a>

                        <button type="submit" class="btn-booking" style="border: none; cursor: pointer;">
                            ✓ Konfirmasi Booking Sekarang
                        </button>
                    </form>
                </div>

            <?php else : ?>

                <!-- TAHAP 1: FORM PILIH JADWAL BOOKING -->
                <form action="" method="POST">
                    <div class="booking-form-grid">
                        <div class="booking-field">
                            <label for="tanggal">Tanggal Main</label>
                            <input
                                type="date"
                                id="tanggal"
                                name="tanggal"
                                value="<?= htmlspecialchars($tanggal) ?>"
                                required
                            >
                        </div>

                        <div class="booking-field">
                            <label for="jam_mulai">Jam Mulai</label>
                            <input
                                type="time"
                                id="jam_mulai"
                                name="jam_mulai"
                                value="<?= htmlspecialchars($jam_mulai) ?>"
                                required
                            >
                        </div>

                        <div class="booking-field">
                            <label for="durasi">Durasi Bermain</label>
                            <select id="durasi" name="durasi" required>
                                <option value="">Pilih durasi</option>
                                <?php for ($i = 1; $i <= 6; $i++) : ?>
                                    <option value="<?= $i ?>" <?= ($durasi == $i) ? 'selected' : '' ?>>
                                        <?= $i ?> Jam
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="booking-form-actions">
                        <a href="index.php" class="btn-secondary-neon">← Kembali ke Home</a>
                        <button type="submit" class="btn-booking" style="border: none; cursor: pointer;">
                            Cek Jadwal & Lanjut →
                        </button>
                    </div>
                </form>

                <?php if ($bentrok) : ?>
                    <div class="alert-bentrok">
                        Jadwal tersebut sudah dibooking oleh pelanggan lain. Silakan pilih tanggal atau jam lain.
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </main>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const header = document.querySelector(".riwayat-header");
        if (header) {
            header.animate([
                { opacity: 0, transform: "translateY(20px)" },
                { opacity: 1, transform: "translateY(0)" }
            ], { duration: 600, easing: "cubic-bezier(0.22, 1, 0.36, 1)", fill: "both" });
        }

        const card = document.querySelector(".booking-card");
        if (card) {
            card.animate([
                { opacity: 0, transform: "translateY(30px) scale(0.97)" },
                { opacity: 1, transform: "translateY(0) scale(1)" }
            ], { duration: 750, delay: 120, easing: "cubic-bezier(0.22, 1, 0.36, 1)", fill: "both" });
        }

        const bentrokAlert = document.querySelector(".alert-bentrok");
        if (bentrokAlert) {
            bentrokAlert.animate([
                { transform: "translateX(0)" },
                { transform: "translateX(-8px)" },
                { transform: "translateX(8px)" },
                { transform: "translateX(-6px)" },
                { transform: "translateX(6px)" },
                { transform: "translateX(0)" }
            ], { duration: 450, delay: 150, easing: "ease-in-out" });
        }
    });
    </script>

</body>
</html>