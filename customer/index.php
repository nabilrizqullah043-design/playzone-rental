<?php
session_start();

require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$queryUser = $koneksi->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$queryUser->execute([$user_id]);

$user = $queryUser->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User tidak ditemukan.");
}

$query = $koneksi->query("
    SELECT *
    FROM ps
");

$psList = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - PlayZone Rental</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>

<body>

    <!-- PEMBUNGKUS NAVBAR + HERO DENGAN BACKGROUND RUANGAN -->
    <div class="top-wrapper">
        <div class="hero-overlay"></div>

        <nav>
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
                <a href="index.php" class="active">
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
                        <img
                            src="../uploads/<?= $user['foto_profil'] ?>"
                            alt="Foto Profil"
                            class="profile-avatar"
                        >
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

        <section class="dashboard-hero">
            <div class="hero-content-grid">
                <!-- SISI KIRI: TEKS SAPAAN & TOMBOL -->
                <div class="dashboard-text hero-left-text">
                    <h1>
                        Halo, <span class="text-blue" id="typing-name" data-nama="<?= htmlspecialchars($user['nama']) ?>"></span><span class="typing-cursor">|</span>
                    </h1>

                    <p class="hero-sub">
                        Mau main PS hari ini?
                        Pilih console favorit kamu dan lakukan booking dengan mudah.
                    </p>

                    <a href="#daftar-ps" class="btn-booking hero-btn">
                        Booking Sekarang >
                    </a>
                </div>

                <!-- SISI KANAN: ILUSTRASI STIK DUALSENSE PS5 NEON -->
                <div class="hero-right-visual">
                    <div class="controller-aura"></div>
                    <svg class="dualsense-svg" viewBox="0 0 520 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <!-- Gradien Bodi Atas (Putih-Silver Futuristik) -->
                            <linearGradient id="bodyWhite" x1="80" y1="40" x2="440" y2="280" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#f8fafc"/>
                                <stop offset="55%" stop-color="#cbd5e1"/>
                                <stop offset="100%" stop-color="#64748b"/>
                            </linearGradient>
                            <!-- Gradien Bodi Tengah (Hitam Glossy) -->
                            <linearGradient id="bodyBlack" x1="150" y1="80" x2="370" y2="260" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#1e293b"/>
                                <stop offset="100%" stop-color="#020617"/>
                            </linearGradient>
                            <!-- Gradien Cahaya Lightbar Neon Biru -->
                            <linearGradient id="neonBlue" x1="170" y1="75" x2="350" y2="165" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#38bdf8"/>
                                <stop offset="50%" stop-color="#1e88ff"/>
                                <stop offset="100%" stop-color="#38bdf8"/>
                            </linearGradient>
                            <!-- Glow Filter untuk Lightbar -->
                            <filter id="neonGlow" x="-20%" y="-20%" width="140%" height="140%">
                                <feGaussianBlur stdDeviation="4.5" result="blur"/>
                                <feMerge>
                                    <feMergeNode in="blur"/>
                                    <feMergeNode in="SourceGraphic"/>
                                </feMerge>
                            </filter>
                        </defs>

                        <!-- Tombol L1 / R1 -->
                        <path d="M108 72 C125 56, 165 54, 182 66 L176 80 L104 86 Z" fill="#0f172a" stroke="#334155" stroke-width="2"/>
                        <path d="M412 72 C395 56, 355 54, 338 66 L344 80 L416 86 Z" fill="#0f172a" stroke="#334155" stroke-width="2"/>

                        <!-- Bodi Utama DualSense -->
                        <path d="M105 82 C135 68, 175 72, 200 76 L320 76 C345 72, 385 68, 415 82 C448 98, 474 176, 482 238 C488 282, 456 306, 430 294 C406 282, 384 232, 360 218 C332 204, 188 204, 160 218 C136 232, 114 282, 90 294 C64 306, 32 282, 38 238 C46 176, 72 98, 105 82 Z" fill="url(#bodyWhite)" stroke="#e2e8f0" stroke-width="2"/>

                        <!-- Bagian Hitam Tengah & Grip Dalam -->
                        <path d="M168 76 L352 76 L336 168 C332 184, 322 196, 304 202 L216 202 C198 196, 188 184, 184 168 Z" fill="url(#bodyBlack)"/>
                        <path d="M148 214 C178 200, 342 200, 372 214 L354 226 C326 214, 194 214, 166 226 Z" fill="#0f172a"/>

                        <!-- Touchpad -->
                        <path d="M178 78 L342 78 L328 154 C325 164, 317 170, 306 170 L214 170 C203 170, 195 164, 192 154 Z" fill="#0f172a" stroke="#334155" stroke-width="1.5"/>

                        <!-- Lightbar Neon Biru Menyala di Pinggir Touchpad -->
                        <path d="M177 80 L191 155 C194 166, 203 172, 215 172 L305 172 C317 172, 326 166, 329 155 L343 80" stroke="url(#neonBlue)" stroke-width="4" stroke-linecap="round" filter="url(#neonGlow)"/>

                        <!-- D-Pad Kiri -->
                        <g fill="#1e293b" stroke="#475569" stroke-width="1.5">
                            <rect x="118" y="106" width="22" height="24" rx="4"/>
                            <rect x="118" y="152" width="22" height="24" rx="4"/>
                            <rect x="94" y="130" width="24" height="22" rx="4"/>
                            <rect x="140" y="130" width="24" height="22" rx="4"/>
                        </g>

                        <!-- Tombol PlayStation (Triangle, Circle, Cross, Square) Kanan -->
                        <g>
                            <!-- Triangle (Atas) -->
                            <circle cx="391" cy="114" r="14" fill="#0f172a" stroke="#475569" stroke-width="1.5"/>
                            <polygon points="391,106 398,119 384,119" stroke="#34d399" stroke-width="2" fill="none"/>
                            <!-- Circle (Kanan) -->
                            <circle cx="421" cy="141" r="14" fill="#0f172a" stroke="#475569" stroke-width="1.5"/>
                            <circle cx="421" cy="141" r="6.5" stroke="#f87171" stroke-width="2" fill="none"/>
                            <!-- Cross (Bawah) -->
                            <circle cx="391" cy="168" r="14" fill="#0f172a" stroke="#475569" stroke-width="1.5"/>
                            <path d="M386 163 L396 173 M396 163 L386 173" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round"/>
                            <!-- Square (Kiri) -->
                            <circle cx="361" cy="141" r="14" fill="#0f172a" stroke="#475569" stroke-width="1.5"/>
                            <rect x="355" y="135" width="12" height="12" stroke="#f472b6" stroke-width="2" fill="none"/>
                        </g>

                        <!-- Analog Stick Kiri -->
                        <circle cx="196" cy="186" r="24" fill="#020617" stroke="#334155" stroke-width="2"/>
                        <circle cx="196" cy="186" r="17" fill="#1e293b" stroke="#64748b" stroke-width="1.5"/>

                        <!-- Analog Stick Kanan -->
                        <circle cx="324" cy="186" r="24" fill="#020617" stroke="#334155" stroke-width="2"/>
                        <circle cx="324" cy="186" r="17" fill="#1e293b" stroke="#64748b" stroke-width="1.5"/>

                        <!-- Logo / Tombol PS Tengah -->
                        <circle cx="260" cy="186" r="10" fill="#0f172a" stroke="#38bdf8" stroke-width="1.5"/>
                        <circle cx="260" cy="186" r="3" fill="#38bdf8"/>
                    </svg>
                </div>
            </div>
        </section>

        <!-- GELOMBANG GRADASI BIRU PEMBATAS -->
        <div class="wave-divider">
            <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                <path d="M0,55 C380,155 760,-10 1440,85 L1440,160 L0,160 Z" fill="none" stroke="#1e6bff" stroke-width="4" class="wave-glow"/>
                <path d="M0,57 C380,157 760,-8 1440,87 L1440,160 L0,160 Z" fill="#040c24"/>
            </svg>
        </div>
    </div>

    <!-- BAGIAN PILIH PLAYSTATION (BACKGROUND BIRU GELAP) -->
    <section class="ps-section" id="daftar-ps">

        <div class="section-title">
            <div class="title-line"></div>
            <h2 class="ps-heading-glow">
                Pilih <span class="text-blue shimmer-ps" id="scramble-ps" data-original="PlayStation">PlayStation</span>
            </h2>
            <p>
                Pilih unit PS yang ingin kamu booking.
            </p>
        </div>

        <div class="ps-container">
            <?php foreach ($psList as $ps): ?>
                <div class="ps-card">
                    <h3><?= $ps['kode_ps'] ?></h3>
                    <p class="ps-type"><?= $ps['jenis_ps'] ?></p>
                    <p class="ps-price">
                        Rp<?= number_format($ps['harga_per_jam'], 0, ',', '.') ?> / jam
                    </p>
                    <p class="ps-status">
                        Status: <span><?= $ps['status'] ?></span>
                    </p>
                    <a href="booking.php?ps_id=<?= $ps['id'] ?>">
                        Booking
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </section>


    <style>
.typing-cursor {
    color: #38bdf8;
    font-weight: 400;
    animation: blinkCursor 0.75s infinite;
    margin-left: 2px;
}

@keyframes blinkCursor {
    0%, 49% { opacity: 1; }
    50%, 100% { opacity: 0; }
}

.shimmer-ps {
    background: linear-gradient(90deg, #38bdf8 0%, #93c5fd 45%, #38bdf8 90%);
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: psShimmerFlow 3s linear infinite;
    filter: drop-shadow(0 0 12px rgba(56, 189, 248, 0.45));
}

@keyframes psShimmerFlow {
    0% { background-position: 0% center; }
    100% { background-position: 200% center; }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // 1. Efek Ketik Berulang pada Nama Customer
    const nameEl = document.getElementById("typing-name");
    if (nameEl) {
        const fullText = nameEl.getAttribute("data-nama") + "!";
        let idx = 0;
        let isDeleting = false;
        nameEl.textContent = "";

        function typeLoop() {
            if (!isDeleting) {
                nameEl.textContent = fullText.substring(0, idx + 1);
                idx++;
                if (idx === fullText.length) {
                    isDeleting = true;
                    setTimeout(typeLoop, 1800);
                    return;
                }
                setTimeout(typeLoop, 90);
            } else {
                nameEl.textContent = fullText.substring(0, idx - 1);
                idx--;
                if (idx === 0) {
                    isDeleting = false;
                    setTimeout(typeLoop, 500);
                    return;
                }
                setTimeout(typeLoop, 50);
            }
        }
        setTimeout(typeLoop, 300);
    }

    // 2. Animasi Muncul Bertahap untuk Paragraf & Tombol Hero
    const heroSub = document.querySelector(".hero-sub");
    const heroBtn = document.querySelector(".hero-btn");

    if (heroSub) {
        heroSub.animate([
            { opacity: 0, transform: "translateY(22px)" },
            { opacity: 1, transform: "translateY(0)" }
        ], { duration: 750, delay: 300, easing: "ease-out", fill: "both" });
    }

    if (heroBtn) {
        heroBtn.animate([
            { opacity: 0, transform: "translateY(22px)" },
            { opacity: 1, transform: "translateY(0)" }
        ], { duration: 750, delay: 500, easing: "ease-out", fill: "both" });
    }

    // 3. Efek Cyber Scramble Berulang pada Judul "PlayStation"
    const psWord = document.getElementById("scramble-ps");
    const scrambleChars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";

    function runPsScramble() {
        if (!psWord) return;
        const original = psWord.getAttribute("data-original");
        clearInterval(psWord._timer);
        let iter = 0;

        psWord._timer = setInterval(() => {
            psWord.textContent = original
                .split("")
                .map((c, idx) => {
                    if (idx < iter) return original[idx];
                    return scrambleChars[Math.floor(Math.random() * scrambleChars.length)];
                })
                .join("");

            iter += 1 / 2;
            if (iter >= original.length) {
                psWord.textContent = original;
                clearInterval(psWord._timer);
            }
        }, 32);
    }

    // 4. Animasi Scroll-Reveal Berulang untuk "Pilih PlayStation" & Kartu-Kartu PS
    const revealTargets = document.querySelectorAll(".section-title, .ps-card");

    const observer = new IntersectionObserver((entries) => {
        let step = 0;
        entries.forEach((entry) => {
            const target = entry.target;
            if (entry.isIntersecting) {
                if (target.classList.contains("section-title")) {
                    runPsScramble();
                }
                target.animate([
                    { opacity: 0, transform: "translateY(40px) scale(0.95)" },
                    { opacity: 1, transform: "translateY(0) scale(1)" }
                ], {
                    duration: 750,
                    delay: step * 120,
                    easing: "cubic-bezier(0.22, 1, 0.36, 1)",
                    fill: "forwards"
                });
                step++;
            } else {
                target.animate([
                    { opacity: 0, transform: "translateY(40px) scale(0.95)" }
                ], {
                    duration: 10,
                    fill: "forwards"
                });
            }
        });
    }, { threshold: 0.08 });

    revealTargets.forEach((el) => observer.observe(el));
});
</script>

</body>
</html>