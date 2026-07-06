<?php
require_once "../includes/security.php";
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

verify_csrf_or_abort('../index.php');

$email = strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    flash_set('error', 'Email atau password salah.');
    header('Location: ../index.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, nama, email, password, role FROM users WHERE email = ? AND status = 'aktif' LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

$valid = false;

if ($user) {
    if (password_verify($password, $user['password'])) {
        $valid = true;
    } elseif (hash_equals((string)$user['password'], md5($password))) {
        $valid = true;
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $upgrade = mysqli_prepare($conn, 'UPDATE users SET password = ? WHERE id = ?');
        mysqli_stmt_bind_param($upgrade, 'si', $newHash, $user['id']);
        mysqli_stmt_execute($upgrade);
        mysqli_stmt_close($upgrade);
    }
}

if (!$valid) {
    flash_set('error', 'Email atau password salah.');
    header('Location: ../index.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['role'] = $user['role'];
unset($_SESSION['csrf_token']);

header('Location: ../dashboard.php');
exit;
