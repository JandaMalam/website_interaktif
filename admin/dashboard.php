<?php
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['username']) || !isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit;
}

// Daftar email admin (backup check)
$admin_emails = [
    'adityaranggajuliyanto@gmail.com', // email admin utama
];

// ==== Sistem pemeriksaan baru ====
$is_admin = false;

// 1️⃣ Cek berdasarkan session role (baru, hasil login via Google)
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $is_admin = true;
}
// 2️⃣ Cek berdasarkan daftar email admin (backup lama)
elseif (in_array($_SESSION['email'], $admin_emails)) {
    $is_admin = true;
    // jika belum ada role di session, tambahkan
    $_SESSION['role'] = 'admin';
}

// Jika bukan admin, keluar dari halaman ini
if (!$is_admin) {
    session_unset();
    session_destroy();
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Admin</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background:#f4f6f9;
      margin:0;
      display:flex;
      min-height:100vh;
    }
    .sidebar {
      width:220px;
      background:#1f2937;
      color:#fff;
      padding:20px 0;
      position:fixed;
      top:0; bottom:0; left:0;
    }
    .sidebar h2 {
      text-align:center;
      margin-bottom:30px;
    }
    .sidebar a {
      display:block;
      color:#fff;
      padding:12px 20px;
      text-decoration:none;
      margin:5px 0;
      border-radius:6px;
    }
    .sidebar a:hover {
      background:#374151;
    }
    .main {
      margin-left:220px;
      flex:1;
      padding:20px;
    }
    header {
      background:#4f46e5;
      color:#fff;
      padding:15px 20px;
      border-radius:10px;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    header a.logout {
      color:#fff;
      background:#ef4444;
      padding:8px 12px;
      border-radius:8px;
      text-decoration:none;
      font-size:14px;
    }
    header a.logout:hover {background:#dc2626;}
    .content {
      margin-top:20px;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="manage_articles.php">📝 Kelola Artikel</a>
    <a href="add_article.php">➕ Tambah Artikel</a>
    <a href="../index.php" target="_blank">🌐 Lihat Website</a>
  </div>

  <div class="main">
    <header>
      <h1>Selamat datang, <?= htmlspecialchars($_SESSION['name'] ?? $_SESSION['username']); ?> 🎉</h1>
      <a href="../logout.php" class="logout">Logout</a>
    </header>

    <div class="content">
      <p>Ini adalah halaman <b>Dashboard Admin</b>. Gunakan menu di samping untuk mengelola website 🚀</p>
    </div>
  </div>
</body>
</html>