<?php
require_once "../includes/security.php";
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../forgot_password.php');
    exit;
}

verify_csrf_or_abort('../forgot_password.php');

$email = strtolower(trim((string)($_POST['email'] ?? '')));
$genericMessage = 'Jika email terdaftar sebagai admin, tautan reset password telah dikirim.';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash_set('success', $genericMessage);
    header('Location: ../forgot_password.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, nama, email FROM users WHERE email = ? AND role = 'admin' AND status = 'aktif' LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

if ($user) {
    mysqli_query($conn, 'DELETE FROM password_reset_tokens WHERE used_at IS NOT NULL OR expires_at < NOW()');

    $invalidate = mysqli_prepare($conn, 'UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
    mysqli_stmt_bind_param($invalidate, 'i', $user['id']);
    mysqli_stmt_execute($invalidate);
    mysqli_stmt_close($invalidate);

    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $expiresAt = date('Y-m-d H:i:s', time() + 3600);

    $insert = mysqli_prepare($conn, 'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($insert, 'iss', $user['id'], $tokenHash, $expiresAt);

    if (mysqli_stmt_execute($insert)) {
        $resetUrl = build_reset_url($user['email'], $token);
        $subject = 'Reset Password Admin Kasirku';
        $message = "Halo {$user['nama']},\n\nKami menerima permintaan reset password akun admin Kasirku.\n\nBuka tautan berikut dalam 60 menit:\n{$resetUrl}\n\nJika Anda tidak meminta reset password, abaikan email ini.\n";
        $headers = "From: no-reply@kasirku.local\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        @mail($user['email'], $subject, $message, $headers);

        if (is_local_environment()) {
            $_SESSION['dev_reset_link'] = $resetUrl;
        }
    }

    mysqli_stmt_close($insert);
}

flash_set('success', $genericMessage);
header('Location: ../forgot_password.php');
exit;
