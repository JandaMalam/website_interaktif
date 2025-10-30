<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

// --- Ambil ID artikel ---
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$artikel = null;

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT a.id, a.judul, a.isi, a.penulis, a.tanggal, k.nama_kategori 
                                   FROM artikel a 
                                   LEFT JOIN kategori k ON a.kategori_id = k.id
                                   WHERE a.id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res && mysqli_num_rows($res) === 1) {
        $artikel = mysqli_fetch_assoc($res);
    }
    mysqli_stmt_close($stmt);
}

// --- Sidebar kategori ---
$kats = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");

// --- Artikel terkait (maks 5 dari kategori sama) ---
$terkait = [];
if ($artikel && !empty($artikel['nama_kategori'])) {
    $katStmt = mysqli_prepare($conn, "SELECT id, judul FROM artikel 
                                      WHERE kategori_id = (SELECT id FROM kategori WHERE nama_kategori = ?) 
                                      AND id != ? 
                                      ORDER BY tanggal DESC 
                                      LIMIT 5");
    mysqli_stmt_bind_param($katStmt, "si", $artikel['nama_kategori'], $id);
    mysqli_stmt_execute($katStmt);
    $resT = mysqli_stmt_get_result($katStmt);
    while ($row = mysqli_fetch_assoc($resT)) {
        $terkait[] = $row;
    }
    mysqli_stmt_close($katStmt);
}

// --- Simpan komentar baru ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nama'], $_POST['isi'])) {
    $nama = trim($_POST['nama']);
    $isi = trim($_POST['isi']);
    if ($id > 0 && $nama !== '' && $isi !== '') {
        $stmt = mysqli_prepare($conn, "INSERT INTO komentar (artikel_id, nama, isi) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iss", $id, $nama, $isi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// --- Ambil komentar ---
$komentar = [];
if ($id > 0) {
    $result = mysqli_query($conn, "SELECT nama, isi, tanggal FROM komentar WHERE artikel_id = $id ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        $komentar[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $artikel ? htmlspecialchars($artikel['judul']) : 'Artikel tidak ditemukan'; ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <h1>Detail Artikel</h1>
</header>

<div class="container">
  <!-- Sidebar -->
  <aside class="glass-card sidebar">
    <h3>Kategori</h3>
    <?php while($k = $kats->fetch_assoc()): ?>
      <a class="sidebar-item" href="blog.php?kategori=<?= $k['id']; ?>">
        <?= htmlspecialchars($k['nama_kategori']); ?>
      </a>
    <?php endwhile; ?>
    <a class="sidebar-item" href="blog.php">Semua</a>

    <?php if (!empty($terkait)): ?>
    <div class="related">
      <h3>Artikel Terkait</h3>
      <ul>
        <?php foreach ($terkait as $t): ?>
          <li><a href="detail.php?id=<?= $t['id']; ?>"><?= htmlspecialchars($t['judul']); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </aside>

  <!-- Konten -->
  <main class="glass-card article-detail">
    <?php if ($artikel): ?>
      <!-- Breadcrumbs -->
      <div class="breadcrumbs">
        <a href="index.php">Home</a> › 
        <a href="blog.php">Blog</a> › 
        <span><?= htmlspecialchars($artikel['judul']); ?></span>
      </div>

      <h2><?= htmlspecialchars($artikel['judul']); ?></h2>
      <div class="meta">
        Ditulis oleh <b><?= htmlspecialchars($artikel['penulis']); ?></b> • <?= $artikel['tanggal']; ?> • Kategori: <?= $artikel['nama_kategori'] ?: '-'; ?>
      </div>
      <div class="content"><?= nl2br(htmlspecialchars($artikel['isi'])); ?></div>
      <p><a href="blog.php" class="back-btn">← Kembali ke Blog</a></p>

      <!-- Komentar -->
      <div class="comments">
        <h3>Komentar</h3>
        <form method="post" class="comment-form">
          <input type="text" name="nama" placeholder="Nama Anda" required>
          <textarea name="isi" placeholder="Tulis komentar..." required></textarea>
          <button type="submit">Kirim</button>
        </form>

        <?php if (!empty($komentar)): ?>
          <ul class="comment-list">
            <?php foreach ($komentar as $k): ?>
              <li>
                <strong><?= htmlspecialchars($k['nama']); ?></strong> 
                <small>(<?= $k['tanggal']; ?>)</small>
                <p><?= nl2br(htmlspecialchars($k['isi'])); ?></p>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>Belum ada komentar. Jadilah yang pertama!</p>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <p>Artikel tidak ditemukan.</p>
      <p><a href="blog.php">← Kembali ke Blog</a></p>
    <?php endif; ?>
  </main>
</div>
</body>
</html>