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

$id = (int)($_POST['id'] ?? 0);
$action = (string)($_POST['action'] ?? 'nonaktif');

if ($id <= 0 || !in_array($action, ['aktif', 'nonaktif'], true)) {
    flash_set('error', 'Permintaan perubahan akun tidak valid.');
    header('Location: ../akun.php');
    exit;
}

if ($id === (int)$_SESSION['user_id'] && $action === 'nonaktif') {
    flash_set('error', 'Akun yang sedang digunakan tidak boleh dinonaktifkan.');
    header('Location: ../akun.php');
    exit;
}

$check = mysqli_prepare($conn, 'SELECT role, status FROM users WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($check, 'i', $id);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);
$target = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($check);

if (!$target) {
    flash_set('error', 'Akun tidak ditemukan.');
    header('Location: ../akun.php');
    exit;
}

if ($action === 'nonaktif' && $target['role'] === 'admin') {
    $countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='admin' AND status='aktif'");
    $adminCount = $countResult ? (int)(mysqli_fetch_assoc($countResult)['total'] ?? 0) : 0;

    if ($adminCount <= 1) {
        flash_set('error', 'Admin aktif terakhir tidak boleh dinonaktifkan.');
        header('Location: ../akun.php');
        exit;
    }
}

if ($target['status'] === $action) {
    flash_set('info', $action === 'aktif' ? 'Akun tersebut sudah aktif.' : 'Akun tersebut sudah nonaktif.');
    header('Location: ../akun.php');
    exit;
}

$update = mysqli_prepare($conn, 'UPDATE users SET status = ? WHERE id = ?');
mysqli_stmt_bind_param($update, 'si', $action, $id);
$success = mysqli_stmt_execute($update);
mysqli_stmt_close($update);

if ($success) {
    flash_set('success', $action === 'aktif' ? 'Akun berhasil diaktifkan kembali.' : 'Akun berhasil dinonaktifkan. Riwayat transaksi tetap tersimpan.');
} else {
    flash_set('error', 'Status akun gagal diperbarui.');
}

header('Location: ../akun.php');
exit;
