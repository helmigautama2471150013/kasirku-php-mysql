<?php
require_once "../includes/security.php";
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

verify_csrf_or_abort('../register.php');

$nama = trim((string)($_POST['nama'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');
$passwordConfirmation = (string)($_POST['password_confirmation'] ?? '');

if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
    flash_set('error', 'Nama harus terdiri dari 3 sampai 100 karakter.');
    header('Location: ../register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    flash_set('error', 'Format email tidak valid.');
    header('Location: ../register.php');
    exit;
}

if (strlen($password) < 8) {
    flash_set('error', 'Password minimal 8 karakter.');
    header('Location: ../register.php');
    exit;
}

if ($password !== $passwordConfirmation) {
    flash_set('error', 'Konfirmasi password tidak sama.');
    header('Location: ../register.php');
    exit;
}

$check = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($check, 's', $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    mysqli_stmt_close($check);
    flash_set('error', 'Email sudah digunakan.');
    header('Location: ../register.php');
    exit;
}
mysqli_stmt_close($check);

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';
$insert = mysqli_prepare($conn, 'INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($insert, 'ssss', $nama, $email, $passwordHash, $role);

if (!mysqli_stmt_execute($insert)) {
    mysqli_stmt_close($insert);
    flash_set('error', 'Akun admin gagal dibuat. Silakan periksa koneksi database.');
    header('Location: ../register.php');
    exit;
}

mysqli_stmt_close($insert);
unset($_SESSION['csrf_token']);
flash_set('success', 'Akun admin berhasil dibuat. Silakan login.');
header('Location: ../index.php');
exit;
