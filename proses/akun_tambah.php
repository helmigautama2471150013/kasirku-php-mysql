<?php
require_once "../includes/auth.php";
require_once "../includes/security.php";
require_once "../config/database.php";

cek_login();
hanya_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../akun.php');
    exit;
}

verify_csrf_or_abort('../akun.php');

$nama = trim((string)($_POST['nama'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');
$role = (string)($_POST['role'] ?? '');

if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
    flash_set('error', 'Nama harus terdiri dari 3 sampai 100 karakter.');
    header('Location: ../akun.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    flash_set('error', 'Format email tidak valid.');
    header('Location: ../akun.php');
    exit;
}

if (strlen($password) < 8) {
    flash_set('error', 'Password minimal 8 karakter.');
    header('Location: ../akun.php');
    exit;
}

if (!in_array($role, ['admin', 'kasir'], true)) {
    flash_set('error', 'Role akun tidak valid.');
    header('Location: ../akun.php');
    exit;
}

$check = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($check, 's', $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    mysqli_stmt_close($check);
    flash_set('error', 'Email sudah digunakan.');
    header('Location: ../akun.php');
    exit;
}
mysqli_stmt_close($check);

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$insert = mysqli_prepare($conn, 'INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($insert, 'ssss', $nama, $email, $passwordHash, $role);
$success = mysqli_stmt_execute($insert);
mysqli_stmt_close($insert);

flash_set($success ? 'success' : 'error', $success ? 'Akun berhasil ditambahkan.' : 'Akun gagal ditambahkan.');
header('Location: ../akun.php');
exit;
