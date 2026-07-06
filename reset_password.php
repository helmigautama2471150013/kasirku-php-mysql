<?php
require_once "includes/security.php";
require_once "config/database.php";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$email = strtolower(trim((string)($_GET['email'] ?? '')));
$token = trim((string)($_GET['token'] ?? ''));
$tokenValid = false;
$userName = '';

if (filter_var($email, FILTER_VALIDATE_EMAIL) && preg_match('/^[a-f0-9]{64}$/', $token)) {
    $tokenHash = hash('sha256', $token);
    $stmt = mysqli_prepare($conn, "
        SELECT u.nama
        FROM password_reset_tokens prt
        INNER JOIN users u ON u.id = prt.user_id
        WHERE u.email = ?
          AND u.role = 'admin'
          AND prt.token_hash = ?
          AND prt.used_at IS NULL
          AND prt.expires_at > NOW()
        LIMIT 1
    ");
    mysqli_stmt_bind_param($stmt, 'ss', $email, $tokenHash);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);

    if ($row) {
        $tokenValid = true;
        $userName = $row['nama'];
    }
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Admin - Kasirku</title>
    <link rel="stylesheet" href="assets/css/login.css?v=<?= time(); ?>">
</head>
<body class="auth-page">
<main class="auth-card">
    <section class="auth-brand">
        <div class="auth-brand-inner">
            <div class="auth-logo-box"><img src="assets/img/logo.png" alt="Logo Kasirku"></div>
            <h1>KASIRKU</h1>
            <div class="auth-line"></div>
            <p class="auth-subtitle">Buat Password Baru</p>
            <div class="auth-feature-list">
                <div class="auth-feature"><div class="auth-feature-icon">8+</div><div><h3>Minimal 8 Karakter</h3><p>Gunakan kombinasi yang tidak mudah ditebak.</p></div></div>
                <div class="auth-feature"><div class="auth-feature-icon">✓</div><div><h3>Konfirmasi Password</h3><p>Ketik ulang password untuk menghindari kesalahan.</p></div></div>
                <div class="auth-feature"><div class="auth-feature-icon">↻</div><div><h3>Token Sekali Pakai</h3><p>Tautan langsung dinonaktifkan setelah berhasil.</p></div></div>
            </div>
        </div>
    </section>

    <section class="auth-form-section">
        <div class="auth-form-box">
            <h2>Reset Password</h2>

            <?php if ($flash): ?>
                <div class="auth-alert auth-alert-<?= htmlspecialchars($flash['type']); ?>"><?= htmlspecialchars($flash['message']); ?></div>
            <?php endif; ?>

            <?php if (!$tokenValid): ?>
                <p class="auth-desc">Tautan reset tidak valid, telah digunakan, atau sudah kedaluwarsa.</p>
                <a class="auth-login-btn auth-button-link" href="forgot_password.php">Minta Tautan Baru</a>
                <div class="auth-links auth-links-center"><a href="index.php">Kembali ke Login</a></div>
            <?php else: ?>
                <p class="auth-desc">Halo, <?= htmlspecialchars($userName); ?>. Masukkan password baru untuk akun admin Anda.</p>
                <form action="proses/reset_password_proses.php" method="POST">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="email" value="<?= htmlspecialchars($email); ?>">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token); ?>">

                    <div class="auth-form-group">
                        <label for="passwordInput">Password Baru</label>
                        <div class="auth-input-box auth-password-box">
                            <span class="auth-input-icon"><svg viewBox="0 0 24 24"><path d="M7 11V8a5 5 0 0 1 10 0v3"></path><rect x="5" y="11" width="14" height="10" rx="2"></rect></svg></span>
                            <input type="password" name="password" id="passwordInput" placeholder="Minimal 8 karakter" minlength="8" required autofocus>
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
                        <label for="passwordConfirmation">Konfirmasi Password Baru</label>
                        <div class="auth-input-box auth-password-box">
                            <span class="auth-input-icon"><svg viewBox="0 0 24 24"><path d="M7 11V8a5 5 0 0 1 10 0v3"></path><rect x="5" y="11" width="14" height="10" rx="2"></rect></svg></span>
                            <input type="password" name="password_confirmation" id="passwordConfirmation" placeholder="Ulangi password baru" minlength="8" required>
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

                    <button type="submit" class="auth-login-btn">Simpan Password Baru</button>
                </form>
            <?php endif; ?>
        </div>
    </section>
</main>
<script src="assets/js/auth.js?v=<?= time(); ?>"></script>
</body>
</html>
