<?php
require 'config/koneksi.php';

$query = $koneksi->query("SELECT * FROM ps");
$psList = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayZone Rental - Sewa PlayStation Mudah & Cepat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=14">
</head>

<body>

    <!-- HERO SECTION + NAVBAR -->
    <div class="landing-hero-wrapper">
        <nav class="navbar anim-slide-down">
            <a href="index.php" class="logo">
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
            </a>

            <div class="nav-menu">
                <a href="index.php" class="active">
                    <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Home</span>
                </a>
                <a href="#daftar-ps">
                    <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="6" width="20" height="12" rx="4"></rect>
                        <line x1="6" y1="12" x2="10" y2="12"></line>
                        <line x1="8" y1="10" x2="8" y2="14"></line>
                        <circle cx="15" cy="11" r="1"></circle>
                        <circle cx="18" cy="13" r="1"></circle>
                    </svg>
                    <span>Daftar PS</span>
                </a>
                <a href="#cara-booking">
                    <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                        <path d="M9 16l2 2 4-4"></path>
                    </svg>
                    <span>Cara Booking</span>
                </a>
                <a href="#tentang">
                    <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>Tentang</span>
                </a>
            </div>

            <div class="nav-buttons">
                <a href="login.php" class="btn-login-outline">
                    <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    <span>Login</span>
                </a>
                <a href="register.php" class="btn-register-glow">
                    <svg class="nav-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    <span>Daftar</span>
                </a>
            </div>
        </nav>

        <section class="hero">
            <div class="hero-text">
                <span class="hero-pill reveal-left" style="--delay: 0.1s;">PLAYSTATION RENTAL LOUNGE</span>
                <h1 class="reveal-left" style="--delay: 0.25s;">
                    Sewa PS, <br>
                    <span class="text-blue neon-pulse" id="typingText">Main Lebih Seru!</span><span class="typing-cursor">|</span>
                </h1>

                <p class="reveal-left" style="--delay: 0.4s;">
                    Nikmati pengalaman bermain PS2 sampai PS5 dengan ruangan nyaman, layar jernih, dan proses booking online yang mudah serta cepat.
                </p>

                <div class="hero-cta-group reveal-left" style="--delay: 0.55s;">
                    <a href="#daftar-ps" class="btn-booking">Booking Sekarang</a>
                    <a href="#cara-booking" class="btn-secondary-hero">Lihat Cara Booking</a>
                </div>
            </div>

            <div class="hero-img reveal-right" style="--delay: 0.35s;">
                <img src="uploads/ps-removebg-preview.png" alt="PlayStation Console">
            </div>
        </section>
    </div>

    <!-- DAFTAR UNIT PS -->
    <section class="ps-list" id="daftar-ps">
        <div class="section-title reveal-up">
            <h2 class="word-reveal">
                <span>Pilih</span>
                <span class="text-blue shimmer-text">PS</span>
                <span class="text-blue shimmer-text">Kamu</span>
            </h2>
            <p class="blur-reveal">Pilih konsol favoritmu dan mulai booking sekarang.</p>
            <div class="title-line"></div>
        </div>

        <div class="ps-container">
            <?php 
            $i = 0;
            foreach ($psList as $ps): 
                $statusLower = strtolower($ps['status']);
                $isAvailable = ($statusLower === 'tersedia');
                $animDirection = ($i % 2 === 0) ? 'reveal-left' : 'reveal-right';
                $delay = ($i % 4) * 0.12;
                $i++;
            ?>
                <div class="ps-card <?= $animDirection ?>" style="--delay: <?= $delay ?>s;">
                    <div class="ps-card-top">
                        <span class="console-tag"><?= htmlspecialchars($ps['jenis_ps']) ?></span>
                        <span class="status-pill <?= $isAvailable ? 'status-ready' : 'status-busy' ?>">
                            <?= ucfirst(htmlspecialchars($ps['status'])) ?>
                        </span>
                    </div>

                    <h3><?= htmlspecialchars($ps['kode_ps']) ?></h3>
                    <p class="ps-type"><?= htmlspecialchars($ps['jenis_ps']) ?> Gaming Station</p>

                    <div class="ps-price">
                        Rp <?= number_format($ps['harga_per_jam'], 0, ',', '.') ?> <span>/ jam</span>
                    </div>

                    <?php if ($isAvailable): ?>
                        <a href="login.php" class="btn-card-booking">Booking Sekarang</a>
                    <?php else: ?>
                        <span class="btn-card-disabled">Sedang Digunakan</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CARA BOOKING (3 LANGKAH MUDAH) -->
    <section class="steps-section" id="cara-booking">
        <div class="section-title reveal-up">
            <h2 class="word-reveal">
                <span>Cara</span>
                <span class="text-blue shimmer-text">Booking</span>
            </h2>
            <p class="blur-reveal">Cukup 3 langkah mudah untuk mulai bermain tanpa perlu antre di lokasi.</p>
            <div class="title-line"></div>
        </div>

        <div class="steps-grid">
            <div class="step-card reveal-left" style="--delay: 0.1s;">
                <div class="step-number">01</div>
                <h3>Daftar / Login Akun</h3>
                <p>Buat akun customer gratis dalam hitungan detik atau masuk menggunakan akun yang sudah terdaftar.</p>
            </div>

            <div class="step-card reveal-up" style="--delay: 0.25s;">
                <div class="step-number">02</div>
                <h3>Pilih Unit & Jadwal</h3>
                <p>Pilih konsol PS favoritmu yang tersedia, tentukan tanggal, jam mulai, dan durasi bermain.</p>
            </div>

            <div class="step-card reveal-right" style="--delay: 0.4s;">
                <div class="step-number">03</div>
                <h3>Datang & Langsung Main</h3>
                <p>Setelah booking dikonfirmasi, kamu tinggal datang sesuai jadwal dan langsung nikmati permainanmu.</p>
            </div>
        </div>
    </section>

    <!-- SECTION TENTANG PLAYZONE -->
    <section class="about-section" id="tentang">
        <div class="about-container">
            <div class="about-header reveal-up">
                <div class="about-line"></div>
                <h2 class="word-reveal">
                    <span>Tentang</span>
                    <span class="text-blue shimmer-text">PlayZone</span>
                    <span class="text-blue shimmer-text">Rental</span>
                </h2>
                <p class="blur-reveal">
                    PlayZone Rental hadir sebagai ruang hiburan gaming modern dengan koleksi konsol PlayStation 2 hingga PlayStation 5 yang terawat, layar jernih beresolusi tinggi, dan sistem reservasi online praktis tanpa antre.
                </p>
            </div>

            <div class="about-grid">
                <div class="about-card reveal-up" style="--delay: 0.1s;">
                    <div class="about-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="4"/><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><circle cx="15" cy="11" r="1"/><circle cx="18" cy="13" r="1"/></svg>
                    </div>
                    <h3>Unit & Stik Terawat</h3>
                    <p>Semua konsol dan controller selalu dicek rutin kebersihan serta responsivitasnya sebelum digunakan.</p>
                </div>

                <div class="about-card reveal-up" style="--delay: 0.2s;">
                    <div class="about-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h3>Booking Online Real-Time</h3>
                    <p>Cek ketersediaan unit dan kunci jadwal main dari mana saja tanpa takut jadwal bentrok.</p>
                </div>

                <div class="about-card reveal-up" style="--delay: 0.3s;">
                    <div class="about-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                    <h3>Lounge Nyaman</h3>
                    <p>Ruangan ber-AC dengan tempat duduk ergonomis dan layar besar yang bikin mabar makin betah.</p>
                </div>

                <div class="about-card reveal-up" style="--delay: 0.4s;">
                    <div class="about-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3>Tarif Transparan</h3>
                    <p>Harga sewa per jam jelas sejak awal sesuai tipe konsol tanpa biaya tambahan tersembunyi.</p>
                </div>
            </div>

            <div class="about-info-bar reveal-up" style="--delay: 0.25s;">
                <div class="info-item">
                    <span>Jam Operasional</span>
                    <strong>Setiap Hari • 10.00 – 02.00 WIB</strong>
                </div>
                <div class="info-item">
                    <span>Lokasi Lounge</span>
                    <strong>Jl. Raya Gaming No. 27, Karawang</strong>
                </div>
                <div class="info-item">
                    <span>Kontak & Bantuan</span>
                    <strong>0812-3456-7890 (WhatsApp Admin)</strong>
                </div>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <p>© <?= date('Y') ?> <strong>PlayZone Rental</strong>. All rights reserved.</p>
    </footer>

    <!-- SCRIPT ANIMASI KETIK + SCROLL REVEAL + CYBER SCRAMBLE (BERULANG) -->
    <script>
        // 1. Efek Ketik Otomatis di Judul Hero
        const words = [
            "Main Lebih Seru!",
            "Booking Tanpa Antre!",
            "Mabar Makin Nyaman!"
        ];
        const typingElement = document.getElementById("typingText");
        let wordIndex = 0;
        let charIndex = words[0].length;
        let isDeleting = true;

        function typeEffect() {
            const currentWord = words[wordIndex];

            if (isDeleting) {
                typingElement.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
            }

            let typingSpeed = isDeleting ? 50 : 90;

            if (!isDeleting && charIndex === currentWord.length) {
                typingSpeed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                typingSpeed = 350;
            }

            setTimeout(typeEffect, typingSpeed);
        }
        setTimeout(typeEffect, 2000);

        // 2. Scroll Reveal (Berulang setiap kali scroll naik/turun)
        const revealElements = document.querySelectorAll('.reveal-left, .reveal-right, .reveal-up');

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                } else {
                    entry.target.classList.remove('is-visible');
                }
            });
        }, {
            threshold: 0.12
        });

        revealElements.forEach((el) => revealObserver.observe(el));

        // 3. Efek Cyber Scramble (Berulang setiap kali Info Bar masuk layar lagi)
        const scrambleTargets = document.querySelectorAll('.about-info-bar .info-item strong');
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789•';

        function scrambleText(el) {
            const finalText = el.getAttribute('data-original') || el.textContent;
            el.setAttribute('data-original', finalText);
            clearInterval(el._scrambleTimer);
            let iteration = 0;

            el._scrambleTimer = setInterval(() => {
                el.textContent = finalText
                    .split('')
                    .map((char, idx) => {
                        if (char === ' ') return ' ';
                        if (idx < iteration) return finalText[idx];
                        return chars[Math.floor(Math.random() * chars.length)];
                    })
                    .join('');

                iteration += 1 / 2;
                if (iteration >= finalText.length) {
                    el.textContent = finalText;
                    clearInterval(el._scrambleTimer);
                }
            }, 25);
        }

        const infoObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    scrambleTargets.forEach((el) => scrambleText(el));
                }
            });
        }, { threshold: 0.4 });

        const infoBar = document.querySelector('.about-info-bar');
        if (infoBar) infoObserver.observe(infoBar);
    </script>

</body>
</html>