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

// POST -> update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');

    if ($id <= 0 || $judul === '' || $isi === '' || $penulis === '') {
        die("Data tidak lengkap. <a href='blog.php'>Kembali</a>");
    }

    $stmt = mysqli_prepare($conn, "UPDATE artikel SET judul=?, isi=?, penulis=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $judul, $isi, $penulis, $id);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: blog.php?status=updated");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}

// GET -> tampilkan form
$artikel = null;
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT id, judul, isi, penulis FROM artikel WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res && mysqli_num_rows($res) === 1) {
        $artikel = mysqli_fetch_assoc($res);
    }
    mysqli_stmt_close($stmt);
}

if (!$artikel) {
    die("Artikel tidak ditemukan. <a href='blog.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Artikel</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f8fafc; margin:0;}
    .wrap {max-width:720px; margin:40px auto; background:#fff; padding:24px; border-radius:14px; box-shadow:0 8px 20px rgba(0,0,0,.06);}
    input, textarea {width:100%; padding:10px; margin:8px 0 16px; border:1px solid #e5e7eb; border-radius:10px;}
    button {padding:10px 16px; border:0; border-radius:10px; cursor:pointer; font-weight:bold; background:#4f46e5; color:#fff;}
  </style>
</head>
<body>
  <div class="wrap">
    <h2>Edit Artikel</h2>
    <form method="POST">
      <input type="hidden" name="id" value="<?= (int)$artikel['id']; ?>">
      <label>Judul</label>
      <input type="text" name="judul" value="<?= htmlspecialchars($artikel['judul']); ?>" required>

      <label>Isi</label>
      <textarea name="isi" rows="8" required><?= htmlspecialchars($artikel['isi']); ?></textarea>

      <label>Penulis</label>
      <input type="text" name="penulis" value="<?= htmlspecialchars($artikel['penulis']); ?>" required>

      <button type="submit">Simpan Perubahan</button>
      <a href="blog.php" style="margin-left:10px;">Batal</a>
    </form>
  </div>
</body>
</html>
