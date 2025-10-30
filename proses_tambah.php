<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$judul   = trim($_POST['judul'] ?? '');
$isi     = trim($_POST['isi'] ?? '');
$penulis = trim($_POST['penulis'] ?? '');

if ($judul === '' || $isi === '' || $penulis === '') {
    die("Semua field wajib diisi. <a href='tambah_artikel.php'>Kembali</a>");
}

$stmt = mysqli_prepare($conn, "INSERT INTO artikel (judul, isi, penulis) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $judul, $isi, $penulis);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: blog.php?status=sukses");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>