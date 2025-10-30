<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include("../config/koneksi.php");

// Pastikan ada ID
if (!isset($_GET['id'])) { die("ID artikel tidak ditemukan!"); }
$id = intval($_GET['id']);

// Ambil artikel
$res = $conn->query("SELECT * FROM artikel WHERE id = $id");
if (!$res || $res->num_rows == 0) { die("Artikel tidak ditemukan!"); }
$artikel = $res->fetch_assoc();

// Ambil kategori
$katRes = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi         = mysqli_real_escape_string($conn, $_POST['isi']);
    $penulis     = mysqli_real_escape_string($conn, $_POST['penulis']);
    $kategori_id = !empty($_POST['kategori_id']) ? intval($_POST['kategori_id']) : null;

    // default: pakai gambar lama
    $gambarPath = $artikel['gambar'];

    // Kalau upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($_FILES['gambar']['name'], PATHINFO_FILENAME));
        $fileName = time() . '_' . $safeName . '.' . strtolower($ext);
        $target   = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            $gambarPath = 'uploads/' . $fileName;
        } else {
            $error = "Upload gambar gagal.";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE artikel SET judul=?, isi=?, penulis=?, gambar=?, kategori_id=? WHERE id=?");
        $stmt->bind_param("ssssii", $judul, $isi, $penulis, $gambarPath, $kategori_id, $id);
        if ($stmt->execute()) {
            echo "<script>alert('Artikel berhasil diperbarui!'); window.location='manage_articles.php';</script>";
            exit;
        } else {
            $error = "Gagal memperbarui artikel: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Artikel</title>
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
    form {background:#fff;padding:20px;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.1);margin-top:20px;}
    input[type="text"], textarea, select {width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:6px;}
    button {background:#4f46e5;color:#fff;border:none;padding:10px 15px;border-radius:8px;cursor:pointer;}
    button:hover {background:#4338ca;}
    img.preview {width:150px;height:110px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;}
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
      <h1>Edit Artikel</h1>
      <a href="../logout.php" class="logout">Logout</a>
    </header>

    <div class="content">
      <?php if (!empty($error)): ?><p style="color:#ef4444;"><?= $error; ?></p><?php endif; ?>
      <form method="POST" enctype="multipart/form-data">
        <label>Judul:</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($artikel['judul']); ?>" required>

        <label>Isi Artikel:</label>
        <textarea name="isi" rows="8" required><?= htmlspecialchars($artikel['isi']); ?></textarea>

        <label>Penulis:</label>
        <input type="text" name="penulis" value="<?= htmlspecialchars($artikel['penulis']); ?>" required>

        <label>Kategori:</label>
        <select name="kategori_id" required>
          <option value="">-- Pilih Kategori --</option>
          <?php while ($row = $katRes->fetch_assoc()): ?>
            <option value="<?= $row['id']; ?>" <?= ($artikel['kategori_id'] == $row['id']) ? 'selected' : ''; ?>>
              <?= htmlspecialchars($row['nama_kategori']); ?>
            </option>
          <?php endwhile; ?>
        </select>

        <label>Gambar (opsional):</label>
        <?php if (!empty($artikel['gambar'])): ?>
          <p><img class="preview" src="../<?= htmlspecialchars($artikel['gambar']); ?>" alt=""></p>
        <?php endif; ?>
        <input type="file" name="gambar" accept="image/*">

        <button type="submit">Update Artikel</button>
      </form>
    </div>
  </div>
</body>
</html>