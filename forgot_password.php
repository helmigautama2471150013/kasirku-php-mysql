<?php
require_once "includes/security.php";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$flash = flash_get();
$devResetLink = $_SESSION['dev_reset_link'] ?? null;
unset($_SESSION['dev_reset_link']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password Admin - Kasirku</title>
    <link rel="stylesheet" href="assets/css/login.css?v=<?= time(); ?>">
</head>
<body class="auth-page">
<main class="auth-card">
    <section class="auth-brand">
        <div class="auth-brand-inner">
            <div class="auth-logo-box"><img src="assets/img/logo.png" alt="Logo Kasirku"></div>
            <h1>KASIRKU</h1>
            <div class="auth-line"></div>
            <p class="auth-subtitle">Pemulihan Akun Admin</p>
            <div class="auth-feature-list">
                <div class="auth-feature"><div class="auth-feature-icon">@</div><div><h3>Khusus Admin</h3><p>Reset hanya diproses untuk email akun administrator.</p></div></div>
                <div class="auth-feature"><div class="auth-feature-icon">⌛</div><div><h3>Berlaku 60 Menit</h3><p>Tautan reset otomatis kedaluwarsa demi keamanan.</p></div></div>
                <div class="auth-feature"><div class="auth-feature-icon">✓</div><div><h3>Sekali Pakai</h3><p>Token tidak dapat digunakan kembali setelah password diganti.</p></div></div>
            </div>
        </div>
    </section>

    <section class="auth-form-section">
        <div class="auth-form-box">
            <h2>Lupa Password?</h2>
            <p class="auth-desc">Masukkan email admin. Sistem akan mengirim tautan untuk membuat password baru.</p>

            <?php if ($flash): ?>
                <div class="auth-alert auth-alert-<?= htmlspecialchars($flash['type']); ?>"><?= htmlspecialchars($flash['message']); ?></div>
            <?php endif; ?>

            <?php if ($devResetLink): ?>
                <div class="auth-alert auth-alert-warning">
                    <b>Mode lokal:</b> server email belum diperlukan. Gunakan tautan pengujian berikut.
                    <a class="auth-dev-link" href="<?= htmlspecialchars($devResetLink); ?>">Buka halaman reset password</a>
                </div>
            <?php endif; ?>

            <form action="proses/forgot_password_proses.php" method="POST">
                <?= csrf_field(); ?>
                <div class="auth-form-group">
                    <label for="email">Email Admin</label>
                    <div class="auth-input-box">
                        <span class="auth-input-icon"><svg viewBox="0 0 24 24"><path d="M4 6h16v12H4V6z"></path><path d="M4 8l8 5 8-5"></path></svg></span>
                        <input type="email" name="email" id="email" placeholder="admin@contoh.com" maxlength="150" required autofocus>
                    </div>
                </div>
                <button type="submit" class="auth-login-btn">Kirim Tautan Reset</button>
            </form>

            <div class="auth-links auth-links-center"><a href="index.php">Kembali ke Login</a></div>
        </div>
    </section>
</main>
</body>
</html>
