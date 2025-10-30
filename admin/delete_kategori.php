<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include("../config/koneksi.php");

// Pastikan ada ID kategori di URL
if (!isset($_GET['id'])) {
    die("ID kategori tidak ditemukan!");
}

$id = intval($_GET['id']);

// Cek apakah kategori masih dipakai artikel
$cek = $conn->query("SELECT COUNT(*) as total FROM artikel WHERE kategori_id = $id");
$data = $cek->fetch_assoc();

if ($data['total'] > 0) {
    echo "<script>alert('Kategori tidak bisa dihapus karena masih dipakai di artikel!'); window.location='manage_categories.php';</script>";
    exit;
}

// Hapus kategori
$sql = "DELETE FROM kategori WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Kategori berhasil dihapus!'); window.location='manage_categories.php';</script>";
    exit;
} else {
    echo "Error: " . $conn->error;
}