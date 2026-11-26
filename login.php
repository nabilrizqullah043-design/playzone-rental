<?php
require 'config/koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $koneksi->prepare("SELECT * FROM users WHERE username = ?");
    $query->execute([$username]);

    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama'];

        if ($user['role'] === 'admin') {
            header('location: admin/index.php');
            exit;
        }

        header('location: customer/index.php');
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PlayZone Rental</title>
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
                    <span id="auth-typing-title" data-text="Selamat Datang"></span><span class="auth-typing-cursor">|</span>
                </h1>
                <p>Masuk ke akun PlayZone Rental kamu untuk mulai booking.</p>
            </div>

            <?php if (isset($error)) : ?>
                <div class="auth-alert-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="auth-form">
                <div class="auth-input-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Masukkan username kamu" 
                        required
                    >
                </div>

                <div class="auth-input-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password kamu" 
                        required
                    >
                </div>

                <button type="submit" class="btn-auth-submit">Login Sekarang</button>
            </form>

            <div class="auth-footer-text">
                Belum punya akun? <a href="register.php">Daftar Sekarang</a>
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
                delay: 250 + (index * 110),
                easing: "cubic-bezier(0.22, 1, 0.36, 1)",
                fill: "both"
            });
        });

        // 5. Efek Shake jika ada pesan error
        const errorBox = document.querySelector(".auth-alert-error");
        if (errorBox) {
            errorBox.animate([
                { transform: "translateX(0)" },
                { transform: "translateX(-8px)" },
                { transform: "translateX(8px)" },
                { transform: "translateX(-6px)" },
                { transform: "translateX(6px)" },
                { transform: "translateX(0)" }
            ], { duration: 450, delay: 200, easing: "ease-in-out" });
        }
    });
    </script>

</body>
</html>