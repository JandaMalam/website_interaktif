<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include("../config/koneksi.php");

// Pastikan ada ID artikel di URL
if (!isset($_GET['id'])) {
    die("ID artikel tidak ditemukan!");
}

$id = intval($_GET['id']);

// Cek artikel ada atau tidak
$result = $conn->query("SELECT * FROM artikel WHERE id = $id");
if ($result->num_rows == 0) {
    die("Artikel tidak ditemukan!");
}

$artikel = $result->fetch_assoc();

// Jika ada gambar, hapus juga file gambar dari folder
if (!empty($artikel['gambar'])) {
    $fileRel = $artikel['gambar'];
    $fileAbs = realpath(__DIR__ . '/../' . $fileRel);
    if ($fileAbs && file_exists($fileAbs)) unlink($fileAbs);
}

// Hapus artikel dari database
$sql = "DELETE FROM artikel WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Artikel berhasil dihapus!'); window.location='manage_articles.php';</script>";
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>