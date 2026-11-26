<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$ps_id = $_GET['id'];

$query = $koneksi->prepare("
    SELECT *
    FROM ps
    WHERE id = ?
");

$query->execute([$ps_id]);
$ps = $query->fetch(PDO::FETCH_ASSOC);

if (!$ps) {
    die("PS tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_ps = $_POST['kode_ps'];
    $jenis_ps = $_POST['jenis_ps'];
    $harga_per_jam = $_POST['harga_per_jam'];
    $status = $_POST['status'];

    $update = $koneksi->prepare("
        UPDATE ps
        SET kode_ps = ?,
            jenis_ps = ?,
            harga_per_jam = ?,
            status = ?
        WHERE id = ?
    ");

    $update->execute([
        $kode_ps,
        $jenis_ps,
        $harga_per_jam,
        $status,
        $ps_id
    ]);

    header('Location: ps.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit PS - PlayZone Rental</title>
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
                <a href="ps.php" class="active">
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
            <!-- HEADER HALAMAN -->
            <div class="page-header-bar">
                <div>
                    <span class="banner-pill">PERBARUI DATA UNIT</span>
                    <h1>Edit <span class="text-blue">Unit PS</span></h1>
                    <p>Ubah informasi kode unit, jenis konsol, harga sewa per jam, atau status ketersediaan unit.</p>
                </div>

                <a href="ps.php" class="btn-secondary-outline">← Kembali ke Daftar PS</a>
            </div>

            <!-- KARTU FORM EDIT PS -->
            <div class="admin-card-box admin-form-container anim-box-up">
                <form action="" method="POST" class="admin-form">
                    <div class="form-group">
                        <label for="kode_ps">Kode PS</label>
                        <input type="text" id="kode_ps" name="kode_ps" value="<?= htmlspecialchars($ps['kode_ps']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="jenis_ps">Jenis PS</label>
                        <select id="jenis_ps" name="jenis_ps" required>
                            <option value="PS2" <?= $ps['jenis_ps'] === 'PS2' ? 'selected' : '' ?>>PS2</option>
                            <option value="PS3" <?= $ps['jenis_ps'] === 'PS3' ? 'selected' : '' ?>>PS3</option>
                            <option value="PS4" <?= $ps['jenis_ps'] === 'PS4' ? 'selected' : '' ?>>PS4</option>
                            <option value="PS5" <?= $ps['jenis_ps'] === 'PS5' ? 'selected' : '' ?>>PS5</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="harga_per_jam">Harga Per Jam (Rp)</label>
                        <input type="number" id="harga_per_jam" name="harga_per_jam" value="<?= htmlspecialchars($ps['harga_per_jam']) ?>" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="status">Status Unit</label>
                        <select id="status" name="status" required>
                            <option value="tersedia" <?= $ps['status'] === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                            <option value="maintenance" <?= $ps['status'] === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary-glow">Simpan Perubahan</button>
                        <a href="ps.php" class="btn-secondary-outline">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>