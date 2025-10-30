<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Artikel</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div style="max-width:720px;margin:40px auto;padding:24px;background:#fff;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,.06);">
    <h2>Form Tambah Artikel</h2>
    <form action="proses_tambah.php" method="POST">
      <label>Judul Artikel</label><br>
      <input type="text" name="judul" required style="width:100%;padding:8px;"><br><br>

      <label>Isi Artikel</label><br>
      <textarea name="isi" rows="8" required style="width:100%;padding:8px;"></textarea><br><br>

      <label>Penulis</label><br>
      <input type="text" name="penulis" value="<?php echo htmlspecialchars($_SESSION['username'] ?? 'admin'); ?>" required style="width:100%;padding:8px;"><br><br>

      <button type="submit" style="padding:10px 16px;border-radius:8px;background:#4f46e5;color:#fff;border:none;">Simpan Artikel</button>
      <a href="blog.php" style="margin-left:12px;">Batal</a>
    </form>
  </div>
</body>
</html>
