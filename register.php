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
    <title>Daftar Admin - Kasirku</title>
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
            <p class="auth-subtitle">Pendaftaran Administrator</p>

            <div class="auth-feature-list">
                <div class="auth-feature">
                    <div class="auth-feature-icon">+</div>
                    <div><h3>Akun Administrator</h3><p>Setiap akun yang didaftarkan melalui halaman ini memiliki akses admin.</p></div>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">✓</div>
                    <div><h3>Password Aman</h3><p>Password disimpan menggunakan hash modern, bukan teks biasa.</p></div>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon">⚙</div>
                    <div><h3>Siap Digunakan</h3><p>Setelah berhasil mendaftar, akun dapat langsung digunakan untuk login.</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="auth-form-section">
        <div class="auth-form-box">
            <h2>Daftar Admin</h2>

            <?php if ($flash): ?>
                <div class="auth-alert auth-alert-<?= htmlspecialchars($flash['type']); ?>">
                    <?= htmlspecialchars($flash['message']); ?>
                </div>
            <?php endif; ?>

            <p class="auth-desc">Buat akun administrator baru untuk mengelola aplikasi Kasirku.</p>

                <form action="proses/register_proses.php" method="POST" autocomplete="off">
                    <?= csrf_field(); ?>

                    <div class="auth-form-group">
                        <label for="nama">Nama Lengkap</label>
                        <div class="auth-input-box">
                            <span class="auth-input-icon">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path></svg>
                            </span>
                            <input type="text" name="nama" id="nama" placeholder="Nama administrator" minlength="3" maxlength="100" required autofocus>
                        </div>
                    </div>

                    <div class="auth-form-group">
                        <label for="email">Email</label>
                        <div class="auth-input-box">
                            <span class="auth-input-icon">
                                <svg viewBox="0 0 24 24"><path d="M4 6h16v12H4V6z"></path><path d="M4 8l8 5 8-5"></path></svg>
                            </span>
                            <input type="email" name="email" id="email" placeholder="admin@contoh.com" maxlength="150" required>
                        </div>
                    </div>

                    <div class="auth-form-group">
                        <label for="passwordInput">Password</label>
                        <div class="auth-input-box auth-password-box">
                            <span class="auth-input-icon">
                                <svg viewBox="0 0 24 24"><path d="M7 11V8a5 5 0 0 1 10 0v3"></path><rect x="5" y="11" width="14" height="10" rx="2"></rect></svg>
                            </span>
                            <input type="password" name="password" id="passwordInput" placeholder="Minimal 8 karakter" minlength="8" required>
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
                    </div>

                    <div class="auth-form-group">
                        <label for="passwordConfirmation">Konfirmasi Password</label>
                        <div class="auth-input-box auth-password-box">
                            <span class="auth-input-icon">
                                <svg viewBox="0 0 24 24"><path d="M7 11V8a5 5 0 0 1 10 0v3"></path><rect x="5" y="11" width="14" height="10" rx="2"></rect></svg>
                            </span>
                            <input type="password" name="password_confirmation" id="passwordConfirmation" placeholder="Ulangi password" minlength="8" required>
                            <button type="button" class="auth-eye-btn" data-toggle-password="passwordConfirmation" aria-label="Tampilkan konfirmasi password" aria-pressed="false">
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
                    </div>

                    <button type="submit" class="auth-login-btn">Daftar sebagai Admin</button>
                </form>

                <div class="auth-links auth-links-center">
                    <a href="index.php">Sudah punya akun? Login</a>
                </div>
        </div>
    </section>
</main>
<script src="assets/js/auth.js?v=<?= time(); ?>"></script>
</body>
</html>
