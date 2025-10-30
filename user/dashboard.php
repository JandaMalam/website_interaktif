<?php
session_start();

// pastikan user login dan bukan admin
if (!isset($_SESSION['username'])) {
    header('Location: ../login.php');
    exit;
}
if (!isset($_SESSION['role']) || $_SESSION['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit;
}

// hubungkan ke database (path diperbaiki)
require_once __DIR__ . '/../config/koneksi.php';

// Normalisasi nama variabel koneksi
// Banyak project memakai $koneksi atau $conn — kita fallback supaya aman.
$db = null;
if (isset($koneksi) && $koneksi instanceof mysqli) {
    $db = $koneksi;
} elseif (isset($conn) && $conn instanceof mysqli) {
    $db = $conn;
} elseif (isset($mysqli) && $mysqli instanceof mysqli) {
    $db = $mysqli;
}

if (!($db instanceof mysqli)) {
    // Pesan error terstruktur (lebih jelas daripada crash)
    echo "<div style='font-family:Arial, sans-serif; text-align:center; margin-top:40px;'>";
    echo "<h3>Kesalahan Koneksi Database</h3>";
    echo "<p style='color:#b91c1c;'>Variabel koneksi database tidak ditemukan. Pastikan <code>config/koneksi.php</code> mendefinisikan <strong>\$koneksi</strong> atau <strong>\$conn</strong> sebagai objek <code>mysqli</code>.</p>";
    echo "<p>Lokasi file yang di-include: <code>" . htmlspecialchars(_DIR_ . '/../config/koneksi.php') . "</code></p>";
    echo "<p><a href='../login.php'>Kembali</a></p>";
    echo "</div>";
    exit;
}

// ambil data user dari database
$username = mysqli_real_escape_string($db, $_SESSION['username']);
$query = mysqli_query($db, "SELECT * FROM users WHERE username='$username' LIMIT 1");
$user = $query ? mysqli_fetch_assoc($query) : null;

// fallback bila data kosong
$_SESSION['name'] = $user['name'] ?? $_SESSION['username'];
$_SESSION['email'] = $user['email'] ?? ($_SESSION['email'] ?? '-');
$_SESSION['avatar'] = !empty($user['avatar']) ? $user['avatar'] : ($_SESSION['avatar'] ?? 'https://www.gravatar.com/avatar/000?d=mp');
$_SESSION['bio'] = $user['bio'] ?? ($_SESSION['bio'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard User</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: "Poppins", Arial, sans-serif;
      background: radial-gradient(circle at top left, #0f172a, #1e293b);
      color: #e2e8f0;
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    header {
      width: 100%;
      padding: 16px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(30, 41, 59, 0.9);
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      backdrop-filter: blur(10px);
      position: sticky;
      top: 0; z-index: 100;
    }
    header h1 { font-size: 20px; color: #38bdf8; margin: 0; letter-spacing:1px; }
    .clock { font-size: 14px; color: #cbd5e1; }
    .main-card {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 16px;
      padding: 30px;
      width: 90%; max-width: 900px; margin-top: 40px;
      box-shadow: 0 0 20px rgba(56,189,248,0.15);
      backdrop-filter: blur(10px);
      animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn { from {opacity:0; transform:translateY(10px);} to {opacity:1; transform:translateY(0);} }
    .user-info { display:flex; align-items:center; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:20px; margin-bottom:20px; }
    .avatar { width:64px; height:64px; border-radius:50%; object-fit:cover; margin-right:16px; box-shadow:0 0 10px rgba(56,189,248,0.4); }
    .user-info h2 { margin:0; font-size:20px; color:#f8fafc; }
    .user-info p { margin:4px 0 0; font-size:14px; color:#94a3b8; }
    .edit-btn { display:inline-block; background:linear-gradient(90deg,#38bdf8,#0ea5e9); color:#fff; text-decoration:none; padding:10px 16px; border-radius:8px; font-weight:500; margin-right:8px; transition:all .2s; }
    .logout-btn { display:inline-block; background:linear-gradient(90deg,#ef4444,#dc2626); color:#fff; text-decoration:none; padding:10px 16px; border-radius:8px; font-weight:500; transition:all .2s; }
    .section { margin-top:25px; }
    .section h3 { font-size:18px; color:#38bdf8; border-left:4px solid #38bdf8; padding-left:10px; margin-bottom:10px; }
    .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:16px; }
    .card-item { background:rgba(255,255,255,0.07); border-radius:12px; padding:16px; box-shadow:0 2px 10px rgba(0,0,0,0.2); transition:transform .2s, box-shadow .2s; }
    footer { margin-top:auto; padding:20px; text-align:center; color:#64748b; font-size:14px; }
  </style>
</head>
<body>
  <header>
    <h1>USER DASHBOARD</h1>
    <div class="clock" id="clock"></div>
  </header>

  <div class="main-card">
    <div class="user-info">
      <img src="<?= htmlspecialchars($_SESSION['avatar']) ?>" alt="avatar" class="avatar">
      <div>
        <h2><?= htmlspecialchars($_SESSION['name']) ?></h2>
        <p><?= htmlspecialchars($_SESSION['email']) ?></p>
      </div>
      <div style="margin-left:auto;">
        <a href="edit_profile.php" class="edit-btn">Edit Profil</a>
        <a href="../logout.php" class="logout-btn">Logout</a>
      </div>
    </div>

    <div class="section">
      <h3>Aktivitas Terbaru</h3>
      <div class="cards">
        <div class="card-item">
          <strong>Login Terakhir:</strong><br>
          <?= htmlspecialchars($user['last_login'] ?? '-') ?>
        </div>
        <div class="card-item">
          <strong>Jumlah Login:</strong><br>
          <?= htmlspecialchars($user['login_count'] ?? 0) ?>
        </div>
        <div class="card-item">
          <strong>Total Kunjungan:</strong><br>
          <?= htmlspecialchars($user['total_visits'] ?? 0) ?>
        </div>
      </div>
    </div>

    <div class="section">
      <h3>Fitur yang Akan Datang</h3>
      <div class="cards">
        <div class="card-item">🌟 Profil Pribadi yang Bisa Diedit</div>
        <div class="card-item">📊 Statistik Aktivitas User</div>
        <div class="card-item">💬 Komentar & Forum Diskusi</div>
      </div>
    </div>
  </div>

  <footer>
    © <?= date('Y') ?> Website Interaktif — Dibuat dengan semangat 💫 oleh Angga
  </footer>

  <script>
    function updateClock() {
      const now = new Date();
      const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
      document.getElementById('clock').textContent = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>
</body>
</html>