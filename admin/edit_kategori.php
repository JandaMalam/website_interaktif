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

// Ambil data kategori lama
$result = $conn->query("SELECT * FROM kategori WHERE id = $id");
if ($result->num_rows == 0) {
    die("Kategori tidak ditemukan!");
}
$kategori = $result->fetch_assoc();

// Jika form disubmit (update kategori)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_kategori = trim($_POST['nama_kategori']);

    if (!empty($nama_kategori)) {
        $sql = "UPDATE kategori SET nama_kategori='$nama_kategori' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Kategori berhasil diperbarui!'); window.location='manage_categories.php';</script>";
            exit;
        } else {
            $error = "Gagal memperbarui kategori: " . $conn->error;
        }
    } else {
        $error = "Nama kategori tidak boleh kosong.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Kategori</title>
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
    .form-container {background:#fff;padding:20px;border-radius:10px;margin-top:20px;box-shadow:0 2px 6px rgba(0,0,0,0.1);max-width:500px;}
    label {display:block;margin-bottom:8px;font-weight:600;}
    input[type="text"] {width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;margin-bottom:15px;}
    button {background:#4f46e5;color:#fff;padding:10px 16px;border:none;border-radius:6px;cursor:pointer;}
    button:hover {background:#4338ca;}
    .error {color:#ef4444;margin-bottom:15px;}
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
      <h1>Edit Kategori</h1>
      <a href="../logout.php" class="logout">Logout</a>
    </header>

    <div class="form-container">
      <?php if (!empty($error)): ?>
        <div class="error"><?= $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" value="<?= htmlspecialchars($kategori['nama_kategori']); ?>" required>
        <button type="submit">Update</button>
      </form>
    </div>
  </div>
</body>
</html>