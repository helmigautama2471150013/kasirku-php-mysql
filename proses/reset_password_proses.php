<?php
require_once "../includes/security.php";
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../forgot_password.php');
    exit;
}

$email = strtolower(trim((string)($_POST['email'] ?? '')));
$token = trim((string)($_POST['token'] ?? ''));
$redirect = '../reset_password.php?email=' . rawurlencode($email) . '&token=' . rawurlencode($token);
verify_csrf_or_abort($redirect);

$password = (string)($_POST['password'] ?? '');
$passwordConfirmation = (string)($_POST['password_confirmation'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
    flash_set('error', 'Tautan reset tidak valid.');
    header('Location: ../forgot_password.php');
    exit;
}

if (strlen($password) < 8) {
    flash_set('error', 'Password baru minimal 8 karakter.');
    header('Location: ' . $redirect);
    exit;
}

if ($password !== $passwordConfirmation) {
    flash_set('error', 'Konfirmasi password tidak sama.');
    header('Location: ' . $redirect);
    exit;
}

$tokenHash = hash('sha256', $token);
mysqli_begin_transaction($conn);

try {
    $stmt = mysqli_prepare($conn, "
        SELECT prt.id AS reset_id, u.id AS user_id
        FROM password_reset_tokens prt
        INNER JOIN users u ON u.id = prt.user_id
        WHERE u.email = ?
          AND u.role = 'admin'
          AND prt.token_hash = ?
          AND prt.used_at IS NULL
          AND prt.expires_at > NOW()
        LIMIT 1
        FOR UPDATE
    ");
    mysqli_stmt_bind_param($stmt, 'ss', $email, $tokenHash);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $reset = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);

    if (!$reset) {
        throw new RuntimeException('invalid_token');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $updateUser = mysqli_prepare($conn, 'UPDATE users SET password = ? WHERE id = ?');
    mysqli_stmt_bind_param($updateUser, 'si', $passwordHash, $reset['user_id']);
    mysqli_stmt_execute($updateUser);
    mysqli_stmt_close($updateUser);

    $markUsed = mysqli_prepare($conn, 'UPDATE password_reset_tokens SET used_at = NOW() WHERE id = ?');
    mysqli_stmt_bind_param($markUsed, 'i', $reset['reset_id']);
    mysqli_stmt_execute($markUsed);
    mysqli_stmt_close($markUsed);

    mysqli_commit($conn);
    unset($_SESSION['csrf_token']);
    flash_set('success', 'Password berhasil diperbarui. Silakan login dengan password baru.');
    header('Location: ../index.php');
    exit;
} catch (Throwable $e) {
    mysqli_rollback($conn);
    flash_set('error', 'Tautan reset tidak valid atau sudah kedaluwarsa.');
    header('Location: ../forgot_password.php');
    exit;
}
