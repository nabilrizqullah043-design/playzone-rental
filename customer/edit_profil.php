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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $foto_profil = $_FILES['foto_profil']['name'];

    if ($foto_profil !== '') {
        $nama_file = time() . '_' . $foto_profil;

        move_uploaded_file(
            $_FILES['foto_profil']['tmp_name'],
            '../uploads/' . $nama_file
        );
        $foto_profil = $nama_file;
    }

    $update = $koneksi->prepare("
        UPDATE users
        SET nama = ?, no_hp = ?, foto_profil = ?
        WHERE id = ?
    ");

    $update->execute([
        $nama,
        $no_hp,
        $foto_profil,
        $user_id
    ]);

    header('Location: profil.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - PlayZone Rental</title>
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

    <!-- KONTEN UTAMA EDIT PROFIL -->
    <main class="riwayat-wrapper">
        <div class="riwayat-header">
            <div class="header-text">
                <h1>Edit <span class="text-blue">Profil</span></h1>
                <p>Perbarui informasi nama, nomor HP, atau foto profil akun kamu.</p>
                <div class="header-line"></div>
            </div>
        </div>

        <div class="profile-card-container">
            <form method="POST" enctype="multipart/form-data" class="profile-card edit-form">
                
                <!-- Preview Foto Profil Saat Ini / Baru -->
                <div class="edit-avatar-section">
                    <?php if (!empty($user['foto_profil'])) : ?>
                        <img src="../uploads/<?= $user['foto_profil'] ?>" alt="Preview Profil" id="avatarPreview" class="profile-main-avatar">
                    <?php else : ?>
                        <img src="" alt="Preview Profil" id="avatarPreview" class="profile-main-avatar" style="display: none;">
                        <div id="avatarInitial" class="profile-main-avatar profile-main-initial">
                            <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>

                    <div class="file-upload-wrapper">
                        <label for="foto_profil" class="btn-upload-neon">Pilih Foto Baru</label>
                        <input 
                            type="file" 
                            id="foto_profil" 
                            name="foto_profil" 
                            accept="image/*" 
                            class="hidden-file-input"
                        >
                        <span class="file-hint" id="fileNameDisplay">Format: JPG, PNG, JPEG</span>
                    </div>
                </div>

                <!-- Input Fields -->
                <div class="form-group-neon">
                    <label for="nama">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        value="<?= htmlspecialchars($user['nama']) ?>" 
                        required
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                <div class="form-group-neon">
                    <label for="no_hp">No. Handphone</label>
                    <input 
                        type="text" 
                        id="no_hp" 
                        name="no_hp" 
                        value="<?= htmlspecialchars($user['no_hp']) ?>" 
                        placeholder="Contoh: 08123456789"
                    >
                </div>

                <!-- Tombol Aksi -->
                <div class="form-actions-neon">
                    <a href="profil.php" class="btn-secondary-neon">Batal</a>
                    <button type="submit" class="btn-booking btn-submit-neon">Simpan Perubahan</button>
                </div>

            </form>
        </div>
    </main>

    <!-- SCRIPT LIVE PREVIEW FOTO PROFIL -->
    <script>
        const fileInput = document.getElementById('foto_profil');
        const avatarPreview = document.getElementById('avatarPreview');
        const avatarInitial = document.getElementById('avatarInitial');
        const fileNameDisplay = document.getElementById('fileNameDisplay');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                fileNameDisplay.textContent = file.name;
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.style.display = 'block';
                    if (avatarInitial) {
                        avatarInitial.style.display = 'none';
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>
</html>