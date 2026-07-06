<?php
require_once "includes/security.php";
require_once "config/database.php";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasirku</title>
    <link rel="stylesheet" href="assets/css/login.css?v=<?= time(); ?>">
</head>
<body class="auth-page">
<main class="auth-card">
    <section class="auth-brand">
        <div class="auth-brand-inner">
            <div class="auth-logo-box">
                <img src="assets/img/logo.png" alt="Logo Kasirku">
            </div>

            <h1>KASIRKU</h1>
            <div class="auth-line"></div>
            <p class="auth-subtitle">Sistem Kasir Modern</p>

            <div class="auth-feature-list">
                <div class="auth-feature">
                    <div class="auth-feature-icon">▥</div>
                    <div><h3>Laporan Lengkap</h3><p>Pantau penjualan secara real-time</p></div>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">✓</div>
                    <div><h3>Aman & Terpercaya</h3><p>Data toko tersimpan dengan aman</p></div>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">⚡</div>
                    <div><h3>Mudah & Cepat</h3><p>Kelola transaksi lebih efisien</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="auth-form-section">
        <div class="auth-form-box">
            <h2>Login Akun</h2>
            <p class="auth-desc">Masuk menggunakan akun admin atau kasir yang sudah terdaftar.</p>

            <?php if ($flash): ?>
                <div class="auth-alert auth-alert-<?= htmlspecialchars($flash['type']); ?>">
                    <?= htmlspecialchars($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form action="proses/login_proses.php" method="POST">
                <?= csrf_field(); ?>

                <div class="auth-form-group">
                    <label for="email">Email</label>
                    <div class="auth-input-box">
                        <span class="auth-input-icon">
                            <svg viewBox="0 0 24 24"><path d="M4 6h16v12H4V6z"></path><path d="M4 8l8 5 8-5"></path></svg>
                        </span>
                        <input type="email" name="email" id="email" placeholder="Masukkan email" maxlength="150" required autofocus>
                    </div>
                </div>

                <div class="auth-form-group">
                    <label for="passwordInput">Password</label>
                    <div class="auth-input-box auth-password-box">
                        <span class="auth-input-icon">
                            <svg viewBox="0 0 24 24"><path d="M7 11V8a5 5 0 0 1 10 0v3"></path><rect x="5" y="11" width="14" height="10" rx="2"></rect></svg>
                        </span>
                        <input type="password" name="password" id="passwordInput" placeholder="Masukkan password" required>
                        <button type="button" class="auth-eye-btn" data-toggle-password="passwordInput" aria-label="Tampilkan password" aria-pressed="false">
                            <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true" hidden>
                                <path d="M3 3l18 18"></path>
                                <path d="M10.6 10.6A3 3 0 0 0 13.4 13.4"></path>
                                <path d="M9.8 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a17.8 17.8 0 0 1-3.1 4.1"></path>
                                <path d="M6.1 6.8C3.5 8.6 2 12 2 12s3.5 7 10 7a10.9 10.9 0 0 0 4.1-.8"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="auth-under-input-row">
                        <a href="forgot_password.php">Lupa password admin?</a>
                    </div>
                </div>

                <button type="submit" class="auth-login-btn">Login</button>
            </form>

            <div class="auth-divider"></div>

            <p class="auth-note">Belum punya akun admin? <a href="register.php">Daftar akun admin</a></p>
        </div>
    </section>
</main>
<script src="assets/js/auth.js?v=<?= time(); ?>"></script>
</body>
</html>
