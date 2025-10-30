<?php
session_start();

/*
  Versi robust include koneksi:
  - Mencoba beberapa path relatif umum
  - Mendukung variabel koneksi $koneksi atau $conn
  - Menampilkan error yang jelas jika koneksi tidak ditemukan
*/

// candidate paths (sesuaikan kalau kamu tahu lokasi pasti)
$candidates = [
    __DIR__ . '/../config/koneksi.php',
];

$included = false;
foreach ($candidates as $path) {
    if (file_exists($path)) {
        require_once $path;
        $included = true;
        break;
    }
}

if (!$included) {
    // Jika gagal, tampilkan penjelasan agar mudah diperbaiki
    header('HTTP/1.1 500 Internal Server Error');
    echo "<h2>Kesalahan: File koneksi database tidak ditemukan</h2>";
    echo "<p>Coba periksa letak file koneksi database di project kamu. Script ini mencari di lokasi berikut (relatif dari folder <code>user/</code>):</p>";
    echo "<ul>";
    foreach ($candidates as $p) echo "<li><code>$p</code></li>";
    echo "</ul>";
    echo "<p>Jika file koneksi kamu berada di lokasi lain, salin path absolut atau relatifnya lalu ganti salah satu entry di array <code>\$candidates</code> pada file <code>user/edit_profile.php</code>.</p>";
    exit;
}

// Normalisasi nama variabel koneksi:
// Banyak project memakai $koneksi, sebagian $conn — kita samakan ke $koneksi.
if (!isset($koneksi) && isset($conn)) {
    $koneksi = $conn;
}

// Pastikan koneksi valid
if (!($koneksi instanceof mysqli)) {
    echo "<h3>Kesalahan koneksi</h3>";
    echo "<p>Variabel koneksi database tidak tersedia atau bukan objek <code>mysqli</code>. Periksa file koneksi kamu (harus mendefinisikan <code>\$koneksi</code> atau <code>\$conn</code> sebagai koneksi mysqli).</p>";
    exit;
}

// Cek user sudah login
if (!isset($_SESSION['username'])) {
    header('Location: ../login.php');
    exit;
}

$username = $_SESSION['username'];

// Proses jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name  = mysqli_real_escape_string($koneksi, $_POST['name'] ?? '');
  $email = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
  $bio   = mysqli_real_escape_string($koneksi, $_POST['bio'] ?? '');

  // Handle upload avatar
  $avatar = $_SESSION['avatar'] ?? null;
  if (!empty($_FILES['avatar']['name'])) {
    $file = $_FILES['avatar'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    // safe ext check (jpg,png,gif,webp)
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $allowed)) {
      $ext = 'png'; // fallback
    }
    $avatarName = 'avatar_' . preg_replace('/[^a-z0-9_\-]/i','', $username) . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/';
    // Pastikan folder upload ada
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }
    $uploadPath = $uploadDir . $avatarName;

    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
      // gagal upload -> tetap lanjut tanpa mengganti avatar
      // (bisa juga set pesan error)
    } else {
      // gunakan path relatif terhadap root project agar mudah dipakai di UI
      $avatar = 'uploads/' . $avatarName;
    }
  }

  // Update data user (gunakan prepared statement lebih aman)
  $sql = "UPDATE users SET name = ?, email = ?, bio = ?, avatar = ? WHERE username = ?";
  $stmt = mysqli_prepare($koneksi, $sql);
  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $bio, $avatar, $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  } else {
    // fallback simple query jika prepare gagal (jangan lupa escape sudah dilakukan)
    $q = "UPDATE users SET name='$name', email='$email', bio='$bio', avatar='$avatar' WHERE username='$username'";
    mysqli_query($koneksi, $q);
  }

  // Update session data
  $_SESSION['name'] = $name;
  $_SESSION['email'] = $email;
  $_SESSION['bio'] = $bio;
  $_SESSION['avatar'] = $avatar;

  header('Location: dashboard.php');
  exit;
}

// Ambil data user untuk ditampilkan
$result = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' LIMIT 1");
$user = $result ? mysqli_fetch_assoc($result) : null;

// fallback values
if ($user) {
  $_SESSION['name'] = $user['name'] ?? $_SESSION['name'] ?? $username;
  $_SESSION['email'] = $user['email'] ?? $_SESSION['email'] ?? '';
  $_SESSION['avatar'] = !empty($user['avatar']) ? $user['avatar'] : ($_SESSION['avatar'] ?? 'https://www.gravatar.com/avatar/000?d=mp');
  $_SESSION['bio'] = $user['bio'] ?? $_SESSION['bio'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Profil</title>
<style>
  body {
    background: #0f172a;
    color: #e2e8f0;
    font-family: "Poppins", sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  form {
    background: rgba(255,255,255,0.05);
    padding: 30px;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 0 20px rgba(0,255,255,0.1);
  }
  input, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: none;
    border-radius: 6px;
    background: rgba(255,255,255,0.1);
    color: #fff;
  }
  button {
    background: linear-gradient(90deg, #38bdf8, #0ea5e9);
    border: none;
    padding: 10px 16px;
    color: white;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
  }
  button:hover {
    opacity: 0.85;
    transform: scale(1.02);
  }
  h2 { text-align:center; margin-bottom:10px; color:#38bdf8; }
  .avatar-preview { display:block; margin:0 auto 10px; width:96px; height:96px; border-radius:50%; object-fit:cover;box-shadow:0 4px 10px rgba(0,0,0,0.4);}
</style>
</head>
<body>

<form method="POST" enctype="multipart/form-data">
  <h2>Edit Profil</h2>
  <img src="<?= htmlspecialchars($_SESSION['avatar'] ?? ($user['avatar'] ?? 'https://www.gravatar.com/avatar/000?d=mp')) ?>" alt="avatar" class="avatar-preview">
  <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? $_SESSION['name'] ?? '') ?>" placeholder="Nama Lengkap" required>
  <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? $_SESSION['email'] ?? '') ?>" placeholder="Email" required>
  <textarea name="bio" rows="3" placeholder="Bio singkat"><?= htmlspecialchars($user['bio'] ?? $_SESSION['bio'] ?? '') ?></textarea>
  <input type="file" name="avatar" accept="image/*">
  <button type="submit">Simpan Perubahan</button>
</form>

</body>
</html>