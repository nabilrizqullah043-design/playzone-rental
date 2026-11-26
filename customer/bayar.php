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

if (!isset($_GET['booking_id']) || empty($_GET['booking_id'])) {
    header('Location: booking_saya.php');
    exit;
}

$booking_id = $_GET['booking_id'];
$query = $koneksi->prepare("
    SELECT bookings.*, ps.kode_ps, ps.jenis_ps
    FROM bookings
    JOIN ps ON bookings.ps_id = ps.id
    WHERE bookings.id = ?
    AND bookings.user_id = ?
");

$query->execute([
    $booking_id,
    $_SESSION['user_id']
]);

$booking = $query->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking tidak ditemukan.");
}

if ($booking['status'] !== 'menunggu') {
    die("Booking ini tidak dapat dibayar.");
}

$cekPembayaran = $koneksi->prepare("
    SELECT *
    FROM payments
    WHERE booking_id = ?
");

$cekPembayaran->execute([$booking_id]);
$payment = $cekPembayaran->fetch(PDO::FETCH_ASSOC);

if ($payment) {
    header('Location: booking_saya.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode = $_POST['metode'];
    $namaFile = null; // Jika database kolom bukti_pembayaran NOT NULL, ubah null menjadi '-'

    // Upload bukti hanya jika metode bukan Cash
    if ($metode !== 'Cash' && isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === UPLOAD_ERR_OK) {
        $bukti = $_FILES['bukti_pembayaran'];
        $namaFile = time() . '_' . basename($bukti['name']);
        $target = '../uploads/' . $namaFile;
        move_uploaded_file($bukti['tmp_name'], $target);
    }

    $insertPayment = $koneksi->prepare("
        INSERT INTO payments (booking_id, metode, bukti_pembayaran, status, tanggal_bayar)
        VALUES (?, ?, ?, ?, ?)
    ");

    $insertPayment->execute([
        $booking_id,
        $metode,
        $namaFile,
        'menunggu',
        date('Y-m-d H:i:s')
    ]);

    header('Location: booking_saya.php?bayar=sukses');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - PlayZone Rental</title>
    <link rel="stylesheet" href="style.css?v=9">
    <style>
        .payment-info-box {
            display: none;
            margin-top: 20px;
            padding: 20px 22px;
            border-radius: 16px;
            background: rgba(14, 165, 233, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.35);
            animation: fadeSlideIn 0.3s ease forwards;
        }

        .payment-info-box.active {
            display: block;
        }

        .payment-info-box h4 {
            color: #38bdf8;
            font-size: 1rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .payment-info-box p {
            color: #cbd5e1;
            font-size: 0.92rem;
            line-height: 1.55;
            margin: 0;
        }

        .rekening-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 12px;
            padding: 14px 18px;
            background: rgba(4, 12, 36, 0.75);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 12px;
        }

        .rekening-detail span {
            display: block;
            font-size: 0.78rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .rekening-detail strong {
            font-size: 1.15rem;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .rekening-detail small {
            display: block;
            color: #38bdf8;
            font-size: 0.85rem;
            margin-top: 2px;
        }

        .btn-copy-neon {
            background: rgba(30, 136, 255, 0.18);
            border: 1px solid rgba(56, 189, 248, 0.5);
            color: #38bdf8;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-copy-neon:hover {
            background: #1e88ff;
            color: #ffffff;
            box-shadow: 0 0 15px rgba(30, 136, 255, 0.5);
        }

        .qris-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
            margin-top: 12px;
        }

        .qris-frame {
            background: #ffffff;
            padding: 14px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(56, 189, 248, 0.35);
            display: inline-block;
        }

        .qris-frame svg {
            display: block;
        }

        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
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
                    <img src="../uploads/<?= htmlspecialchars($user['foto_profil']) ?>" alt="Foto Profil" class="profile-avatar">
                <?php else: ?>
                    <div class="profile-avatar profile-initial">
                        <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                    </div>
                <?php endif; ?>

                <span><?= htmlspecialchars($user['nama'] ?? 'Customer') ?></span>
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

    <!-- KONTEN UTAMA PEMBAYARAN -->
    <main class="booking-wrapper">
        <div class="riwayat-header">
            <div class="header-text">
                <h1>Konfirmasi <span class="text-blue">Pembayaran</span></h1>
                <p>Pilih metode pembayaran untuk mengunci jadwal bermain PlayStation kamu.</p>
                <div class="header-line"></div>
            </div>
        </div>

        <div class="booking-card">
            <div class="receipt-grid">
                <div class="receipt-item">
                    <span>Unit PS</span>
                    <strong><?= htmlspecialchars($booking['kode_ps']) ?> (<?= htmlspecialchars($booking['jenis_ps']) ?>)</strong>
                </div>
                <div class="receipt-item">
                    <span>Tanggal</span>
                    <strong><?= date('d M Y', strtotime($booking['tanggal'])) ?></strong>
                </div>
                <div class="receipt-item">
                    <span>Jam Bermain</span>
                    <strong><?= substr($booking['jam_mulai'], 0, 5) ?> - <?= substr($booking['jam_selesai'], 0, 5) ?> WIB</strong>
                </div>
                <div class="receipt-item highlight-total">
                    <span>Total Pembayaran</span>
                    <strong>Rp<?= number_format($booking['total_harga'], 0, ',', '.') ?></strong>
                </div>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="booking-form-grid" style="grid-template-columns: 1fr;">
                    <div class="booking-field">
                        <label for="metode">Pilih Metode Pembayaran</label>
                        <select id="metode" name="metode" required>
                            <option value="">-- Pilih metode pembayaran --</option>
                            <option value="Cash">Cash (Bayar di Tempat / Kasir)</option>
                            <option value="Transfer">Transfer Bank (BCA)</option>
                            <option value="QRIS">QRIS (Scan Kode QR)</option>
                            <option value="E-Wallet">E-Wallet (DANA / OVO / GoPay)</option>
                        </select>
                    </div>
                </div>

                <!-- 1. INFO METODE CASH -->
                <div id="info-cash" class="payment-info-box">
                    <h4>💵 Pembayaran Tunai di Kasir (On-Site)</h4>
                    <p>
                        Tidak perlu mengunggah bukti pembayaran. Silakan datang minimal <strong>10 menit sebelum jadwal main</strong> dan lakukan pembayaran tunai sebesar <strong>Rp<?= number_format($booking['total_harga'], 0, ',', '.') ?></strong> langsung di meja kasir <strong>PlayZone Lounge</strong>.
                    </p>
                </div>

                <!-- 2. INFO METODE TRANSFER BANK -->
                <div id="info-transfer" class="payment-info-box">
                    <h4>🏦 Transfer Bank Tujuan</h4>
                    <p>Silakan transfer sesuai nominal total tagihan ke rekening resmi berikut, lalu unggah bukti transfer di bawah:</p>
                    <div class="rekening-card">
                        <div class="rekening-detail">
                            <span>Bank Central Asia (BCA)</span>
                            <strong id="no-rek">8291047281</strong>
                            <small>a.n. PlayZone Rental Indonesia</small>
                        </div>
                        <button type="button" class="btn-copy-neon" onclick="copyText('8291047281', this)">
                            Salin No. Rekening
                        </button>
                    </div>
                </div>

                <!-- 3. INFO METODE QRIS -->
                <div id="info-qris" class="payment-info-box">
                    <h4>📱 Scan QRIS PlayZone Rental</h4>
                    <p>Scan kode QR di bawah ini menggunakan aplikasi Mobile Banking atau E-Wallet (GoPay, OVO, DANA, ShopeePay), lalu unggah bukti pembayaran:</p>
                    <div class="qris-box">
                        <div class="qris-frame">
                            <!-- QR Code SVG Visual Siap Scan -->
                            <svg width="160" height="160" viewBox="0 0 100 100" fill="#040c24">
                                <rect x="5" y="5" width="25" height="25" fill="none" stroke="#040c24" stroke-width="5"/>
                                <rect x="12" y="12" width="11" height="11"/>
                                <rect x="70" y="5" width="25" height="25" fill="none" stroke="#040c24" stroke-width="5"/>
                                <rect x="77" y="12" width="11" height="11"/>
                                <rect x="5" y="70" width="25" height="25" fill="none" stroke="#040c24" stroke-width="5"/>
                                <rect x="12" y="77" width="11" height="11"/>
                                <rect x="38" y="8" width="8" height="8"/>
                                <rect x="52" y="8" width="8" height="16"/>
                                <rect x="38" y="24" width="8" height="8"/>
                                <rect x="8" y="40" width="14" height="8"/>
                                <rect x="30" y="40" width="18" height="8"/>
                                <rect x="56" y="38" width="10" height="14"/>
                                <rect x="74" y="42" width="18" height="8"/>
                                <rect x="12" y="55" width="12" height="8"/>
                                <rect x="36" y="56" width="12" height="12"/>
                                <rect x="56" y="60" width="14" height="8"/>
                                <rect x="78" y="58" width="14" height="14"/>
                                <rect x="40" y="76" width="8" height="16"/>
                                <rect x="56" y="76" width="16" height="8"/>
                                <rect x="80" y="80" width="12" height="12"/>
                            </svg>
                        </div>
                        <small style="color: #38bdf8; font-weight: 600;">NMID: ID1026889912345 • PLAYZONE RENTAL</small>
                    </div>
                </div>

                <!-- 4. INFO METODE E-WALLET -->
                <div id="info-ewallet" class="payment-info-box">
                    <h4>📲 Transfer E-Wallet (DANA / OVO / GoPay)</h4>
                    <p>Kirim saldo sesuai nominal tagihan ke nomor E-Wallet resmi berikut, lalu unggah screenshot bukti berhasil:</p>
                    <div class="rekening-card">
                        <div class="rekening-detail">
                            <span>DANA / OVO / GoPay</span>
                            <strong id="no-ewallet">081288997766</strong>
                            <small>a.n. PlayZone Rental</small>
                        </div>
                        <button type="button" class="btn-copy-neon" onclick="copyText('081288997766', this)">
                            Salin Nomor
                        </button>
                    </div>
                </div>

                <!-- KOLOM UPLOAD BUKTI (OTOMATIS MUNCUL UNTUK NON-CASH) -->
                <div id="upload-wrapper" class="booking-field" style="display: none; margin-top: 22px;">
                    <label for="bukti_pembayaran">Upload Bukti Pembayaran (.jpg, .jpeg, .png)</label>
                    <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept=".jpg,.jpeg,.png">
                </div>

                <div class="booking-form-actions">
                    <a href="booking_saya.php" class="btn-secondary-neon">← Kembali</a>
                    <button type="submit" id="btn-submit-bayar" class="btn-booking" style="border: none; cursor: pointer;">
                        Konfirmasi Pembayaran →
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        const metodeSelect = document.getElementById('metode');
        const infoCash = document.getElementById('info-cash');
        const infoTransfer = document.getElementById('info-transfer');
        const infoQris = document.getElementById('info-qris');
        const infoEwallet = document.getElementById('info-ewallet');
        const uploadWrapper = document.getElementById('upload-wrapper');
        const buktiInput = document.getElementById('bukti_pembayaran');
        const btnSubmit = document.getElementById('btn-submit-bayar');

        metodeSelect.addEventListener('change', function() {
            const val = this.value;

            // Sembunyikan semua panel info terlebih dahulu
            [infoCash, infoTransfer, infoQris, infoEwallet].forEach(el => el.classList.remove('active'));

            if (val === 'Cash') {
                infoCash.classList.add('active');
                uploadWrapper.style.display = 'none';
                buktiInput.required = false;
                buktiInput.value = '';
                btnSubmit.textContent = 'Konfirmasi Bayar Cash →';
            } else if (val === 'Transfer') {
                infoTransfer.classList.add('active');
                uploadWrapper.style.display = 'flex';
                buktiInput.required = true;
                btnSubmit.textContent = 'Kirim Bukti Transfer →';
            } else if (val === 'QRIS') {
                infoQris.classList.add('active');
                uploadWrapper.style.display = 'flex';
                buktiInput.required = true;
                btnSubmit.textContent = 'Kirim Bukti QRIS →';
            } else if (val === 'E-Wallet') {
                infoEwallet.classList.add('active');
                uploadWrapper.style.display = 'flex';
                buktiInput.required = true;
                btnSubmit.textContent = 'Kirim Bukti E-Wallet →';
            } else {
                uploadWrapper.style.display = 'none';
                buktiInput.required = false;
                btnSubmit.textContent = 'Konfirmasi Pembayaran →';
            }
        });

        function copyText(text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                const original = btn.textContent;
                btn.textContent = '✓ Tersalin!';
                setTimeout(() => {
                    btn.textContent = original;
                }, 1800);
            });
        }
    </script>

</body>
</html>