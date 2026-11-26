<?php
session_start();

require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$query = $koneksi->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$query->execute([$user_id]);
$user = $query->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - PlayZone Rental</title>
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
                    <img src="../uploads/<?= $user['foto_profil'] ?>" alt="Foto Profil" class="profile-avatar">
                <?php else: ?>
                    <div class="profile-avatar profile-initial">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                <?php endif; ?>

                <span><?= $user['nama'] ?></span>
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

    <!-- KONTEN UTAMA PROFIL SAYA -->
    <main class="riwayat-wrapper">
        <div class="riwayat-header">
            <div class="header-text">
                <h1>Profil <span class="text-blue">Saya</span></h1>
                <p>Informasi akun member PlayZone Rental kamu.</p>
                <div class="header-line"></div>
            </div>
        </div>

        <div class="profile-card-container">
            <div class="profile-card">
                <!-- Bagian Atas: Foto Profil & Nama -->
                <div class="profile-card-top">
                    <?php if (!empty($user['foto_profil'])) : ?>
                        <img src="../uploads/<?= $user['foto_profil'] ?>" alt="Foto Profil" class="profile-main-avatar">
                    <?php else : ?>
                        <div class="profile-main-avatar profile-main-initial">
                            <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>

                    <div class="profile-headline">
                        <h2><?= htmlspecialchars($user['nama']) ?></h2>
                        <span class="role-badge">Customer Member</span>
                        <?php if (empty($user['foto_profil'])) : ?>
                            <p class="no-photo-note">Belum ada foto profil.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Bagian Tengah: Detail Data Akun -->
                <div class="profile-details-grid">
                    <div class="detail-item">
                        <span class="detail-label">Nama Lengkap</span>
                        <p class="detail-value"><?= htmlspecialchars($user['nama']) ?></p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Username</span>
                        <p class="detail-value">@<?= htmlspecialchars($user['username']) ?></p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">No. Handphone</span>
                        <p class="detail-value"><?= !empty($user['no_hp']) ? htmlspecialchars($user['no_hp']) : '-' ?></p>
                    </div>
                </div>

                <!-- Bagian Bawah: Tombol Kembali & Edit Profil -->
                <div class="profile-card-actions" style="justify-content: space-between; align-items: center; gap: 12px;">
                    <a href="index.php" class="btn-secondary-neon">← Kembali ke Home</a>
                    <a href="edit_profil.php" class="btn-booking">Edit Profil</a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>