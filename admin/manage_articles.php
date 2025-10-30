<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil semua artikel beserta kategori
$sql = "SELECT a.*, k.nama_kategori 
        FROM artikel a 
        LEFT JOIN kategori k ON a.kategori_id = k.id 
        ORDER BY a.id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kelola Artikel</title>
  <style>
    body {font-family:'Poppins',sans-serif;background:#f4f6f9;margin:0;display:flex;min-height:100vh;}
    .sidebar {width:220px;background:#1f2937;color:#fff;padding:20px 0;position:fixed;top:0;bottom:0;left:0;}
    .sidebar h2 {text-align:center;margin-bottom:30px;}
    .sidebar a {display:block;color:#fff;padding:12px 20px;text-decoration:none;margin:6px 0;border-radius:6px;}
    .sidebar a:hover {background:#374151;}
    .main {margin-left:220px;flex:1;padding:20px;}
    header {background:#4f46e5;color:#fff;padding:15px 20px;border-radius:10px;display:flex;justify-content:space-between;align-items:center;}
    header a.logout {color:#fff;background:#ef4444;padding:8px 12px;border-radius:8px;text-decoration:none;font-size:14px;}
    header a.logout:hover {background:#dc2626;}
    .btn {padding:8px 12px;border-radius:8px;text-decoration:none;color:#fff;font-size:14px;}
    .btn-add {background:#10b981;}
    .btn-add:hover {background:#059669;}
    .btn-edit {background:#3b82f6;}
    .btn-edit:hover {background:#2563eb;}
    .btn-delete {background:#ef4444;}
    .btn-delete:hover {background:#dc2626;}
    table {width:100%;border-collapse:collapse;margin-top:20px;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    th, td {padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top;}
    th {background:#eef2ff;}
    img.thumb {width:70px;height:50px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb;}
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="manage_articles.php">📝 Kelola Artikel</a>
    <a href="add_article.php">➕ Tambah Artikel</a>
    <a href="manage_categories.php">📂 Kelola Kategori</a>
    <a href="../index.php" target="_blank">🌐 Lihat Website</a>
  </div>

  <div class="main">
    <header>
      <h1>Kelola Artikel</h1>
      <a href="../logout.php" class="logout">Logout</a>
    </header>

    <a href="add_article.php" class="btn btn-add">+ Tambah Artikel Baru</a>

    <table>
      <tr>
        <th>ID</th>
        <th>Gambar</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Penulis</th>
        <th>Tanggal</th>
        <th style="width:150px;">Aksi</th>
      </tr>
      <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td>
              <?php if (!empty($row['gambar'])): ?>
                <img class="thumb" src="../<?= htmlspecialchars($row['gambar']); ?>" alt="">
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['judul']); ?></td>
            <td><?= !empty($row['nama_kategori']) ? htmlspecialchars($row['nama_kategori']) : '-'; ?></td>
            <td><?= htmlspecialchars($row['penulis']); ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td>
              <a class="btn btn-edit" href="edit_article.php?id=<?= $row['id']; ?>">Edit</a>
              <a class="btn btn-delete" href="delete_article.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus artikel ini?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" style="text-align:center;">Belum ada data</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>