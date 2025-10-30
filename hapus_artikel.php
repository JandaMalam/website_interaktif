<?php
include 'config/koneksi.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("ID tidak valid. <a href='blog.php'>Kembali</a>");
}

$stmt = mysqli_prepare($conn, "DELETE FROM artikel WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: blog.php?status=deleted");
    exit;
} else {
    echo "Gagal hapus: " . mysqli_error($conn);
}
?>