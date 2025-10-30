<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include("../config/koneksi.php");

// Ambil daftar kategori
$result = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kelola Kategori</title>
  <style>
    body {font-family:'Poppins',sans-serif;background:#f4f6f9;margin:0;display:flex;min-height:100vh;}
    .sidebar {width:220px;background:#1f2937;color:#fff;padding:20px 0;position:fixed;top:0;bottom:0;left:0;}
    .sidebar h2 {text-align:center;margin-bottom:30px;}
    .sidebar a {display:block;color:#fff;padding:12px 20px;text-decoration:none;margin:5px 0;border-radius:6px;}
    .sidebar a:hover {background:#374151;}
    .main {margin-left:220px;flex:1;padding:20px;}
    header {background:#4f46e5;color:#fff;padding:15px 20px;border-radius:10px;display:flex;justify-content:space-between;align-items:center;}
    header a.logout {color:#fff;background:#ef4444;padding:8px 12px;border-radius:8px;text-decoration:none;font-size:14px;}
    header a.logout:hover {background:#dc2626;}
    table {width:100%;border-collapse:collapse;margin-top:20px;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    th, td {padding:12px;text-align:left;border-bottom:1px solid #ddd;}
    th {background:#f9fafb;}
    tr:hover {background:#f1f5f9;}
    .btn {padding:6px 12px;border-radius:6px;text-decoration:none;color:#fff;font-size:14px;}
    .btn-add {background:#10b981;}
    .btn-add:hover {background:#059669;}
    .btn-edit {background:#3b82f6;}
    .btn-edit:hover {background:#2563eb;}
    .btn-delete {background:#ef4444;}
    .btn-delete:hover {background:#dc2626;}
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="manage_articles.php">📝 Kelola Artikel</a>
    <a href="add_article.php">➕ Tambah Artikel</a>
    <a href="manage_categories.php">📂 Kelola Kategori</a>
    <a href="../index.php" target="_blank">🌐 Lihat Website</a>
  </div>

  <!-- Main -->
  <div class="main">
    <header>
      <h1>Kelola Kategori</h1>
      <a href="../logout.php" class="logout">Logout</a>
    </header>

    <div class="content">
      <a href="add_kategori.php" class="btn btn-add">+ Tambah Kategori</a>
      <table>
        <tr>
          <th>ID</th>
          <th>Nama Kategori</th>
          <th>Aksi</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id']; ?></td>
              <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
              <td>
                <a href="edit_kategori.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete_kategori.php?id=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" style="text-align:center;">Belum ada kategori</td>
          </tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
</body>
</html>