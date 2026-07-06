<?php
include "../includes/auth.php";
include "../config/database.php";

cek_login();
hanya_admin();

if (!isset($_GET['id'])) {
    header("Location: ../barang.php");
    exit;
}

$id = (int)$_GET['id'];

// Soft delete
$query = mysqli_query(
    $conn,
    "UPDATE barang
     SET status='nonaktif'
     WHERE id='$id'"
);

header("Location: ../barang.php");
exit;
?>