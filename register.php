<?php
require 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $query = $koneksi->prepare("
        INSERT INTO users (nama, username, password, no_hp, role)
        VALUES (?, ?, ?, ?, ?)
    ");

    $query->execute([
        $nama,
        $username,
        $passwordHash,
        $no_hp,
        'customer'
    ]);

    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - PlayZone Rental</title>
    <link rel="stylesheet" href="style.css?v=3">
    <style>
        .auth-typing-cursor {
            color: #38bdf8;
            font-weight: 400;
            animation: authBlink 0.75s infinite;
            margin-left: 2px;
        }

        @keyframes authBlink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }
    </style>
</head>

<body class="auth-page">

    <div class="auth-container">
        <a href="index.php" class="auth-back-link">← Kembali ke Beranda</a>

        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">
                    PlayZone <span class="text-blue">Rental</span>
                </div>
                <h1>
                    <span id="auth-typing-title" data-text="Buat Akun Baru"></span><span class="auth-typing-cursor">|</span>
                </h1>
                <p>Daftar sekarang untuk mulai booking konsol PlayStation favoritmu.</p>
            </div>

            <form action="" method="POST" class="auth-form">
                <div class="auth-input-group">
                    <label for="nama">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        placeholder="Masukkan nama lengkap kamu" 
                        required
                    >
                </div>

                <div class="auth-input-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Buat username untuk login" 
                        required
                    >
                </div>

                <div class="auth-input-group">
                    <label for="no_hp">Nomor HP</label>
                    <input 
                        type="text" 
                        id="no_hp" 
                        name="no_hp" 
                        placeholder="Contoh: 08123456789"
                    >
                </div>

                <div class="auth-input-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Buat password yang kuat" 
                        required
                    >
                </div>

                <button type="submit" class="btn-auth-submit">Daftar Sekarang</button>
            </form>

            <div class="auth-footer-text">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        // 1. Animasi Link Kembali
        const backLink = document.querySelector(".auth-back-link");
        if (backLink) {
            backLink.animate([
                { opacity: 0, transform: "translateY(-15px)" },
                { opacity: 1, transform: "translateY(0)" }
            ], { duration: 600, easing: "cubic-bezier(0.22, 1, 0.36, 1)", fill: "both" });
        }

        // 2. Animasi Kartu Utama
        const authCard = document.querySelector(".auth-card");
        if (authCard) {
            authCard.animate([
                { opacity: 0, transform: "translateY(32px) scale(0.96)" },
                { opacity: 1, transform: "translateY(0) scale(1)" }
            ], { duration: 750, delay: 100, easing: "cubic-bezier(0.22, 1, 0.36, 1)", fill: "both" });
        }

        // 3. Efek Ketik pada Judul
        const titleEl = document.getElementById("auth-typing-title");
        if (titleEl) {
            const fullText = titleEl.getAttribute("data-text");
            let idx = 0;
            titleEl.textContent = "";

            function typeTitle() {
                if (idx < fullText.length) {
                    titleEl.textContent += fullText.charAt(idx);
                    idx++;
                    setTimeout(typeTitle, 75);
                }
            }
            setTimeout(typeTitle, 300);
        }

        // 4. Animasi Input, Tombol & Footer Berurutan
        const formItems = document.querySelectorAll(".auth-header p, .auth-input-group, .btn-auth-submit, .auth-footer-text");
        formItems.forEach((el, index) => {
            el.animate([
                { opacity: 0, transform: "translateY(18px)" },
                { opacity: 1, transform: "translateY(0)" }
            ], {
                duration: 600,
                delay: 250 + (index * 100),
                easing: "cubic-bezier(0.22, 1, 0.36, 1)",
                fill: "both"
            });
        });
    });
    </script>

</body>
</html>