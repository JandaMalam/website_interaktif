<?php
session_start();
require_once 'vendor/autoload.php';
include 'config/koneksi.php';

// === KONFIGURASI GOOGLE OAUTH 2.0 ===
$client = new Google\Client();
$client->setClientId('996502855985-gkktdnm1p4rj3e95h795snapapu9lqsg.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/website_interaktif/google-callback.php'); 
$client->addScope('email');
$client->addScope('profile');

// === Buat URL Login Google ===
try {
    $google_login_url = $client->createAuthUrl();
} catch (Exception $e) {
    $google_login_url = '#';
}

// === PROSES LOGIN MANUAL ===
$error = '';
if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, password, role, name, avatar FROM users WHERE username = ? AND login_method = 'manual'");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($res && mysqli_num_rows($res) === 1) {
            $data = mysqli_fetch_assoc($res);
            $hash = $data['password'];

            $valid = password_verify($password, $hash) || md5($password) === $hash;

            if ($valid) {
                $_SESSION['username'] = $data['username'];
                $_SESSION['name'] = $data['name'] ?: $data['username'];
                $_SESSION['avatar'] = $data['avatar'] ?: 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($data['username'])));
                $_SESSION['role'] = $data['role'];
                $_SESSION['login_method'] = 'manual';
                header("Location: admin/dashboard.php");
                exit;
            } else {
                $error = "Username atau password salah.";
            }
        } else {
            $error = "Akun tidak ditemukan atau akun ini menggunakan login Google.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Website Interaktif</title>
<link rel="stylesheet" href="assets/style.css">
<style>
body {
  background: radial-gradient(circle at top, #0f172a, #020617);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  font-family: 'Poppins', sans-serif;
}
.login-container {
  width: 100%;
  max-width: 400px;
  background: rgba(255,255,255,0.05);
  padding: 30px;
  border-radius: 16px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
  backdrop-filter: blur(8px);
  text-align: center;
}
.login-container h2 {
  color: #a5b4fc;
  margin-bottom: 20px;
  font-size: 24px;
  font-weight: 600;
}
.login-container input {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  background: rgba(255,255,255,0.08);
  border: 1px solid #334155;
  border-radius: 8px;
  color: #fff;
}
.login-container button {
  width: 100%;
  padding: 12px;
  margin-top: 10px;
  background: #4f46e5;
  border: none;
  border-radius: 8px;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}
.login-container button:hover {
  background: #4338ca;
}
.google-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  gap: 10px;
  margin-top: 15px;
  background: #4285F4;
  color: white;
  border: none;
  border-radius: 8px;
  padding: 12px 20px;
  font-weight: 600;
  text-decoration: none;
  transition: background 0.3s;
}
.google-btn:hover {
  background: #357ae8;
}
.google-btn img {
  width: 22px;
  height: 22px;
}
.error {
  color: #f87171;
  margin-bottom: 10px;
  font-size: 14px;
}
.back-home {
  display: block;
  margin-top: 25px;
  color: #818cf8;
  text-decoration: underline;
  font-size: 14px;
}
</style>
</head>
<body>
  <div class="login-container">
    <h2>Login ke Akun</h2>

    <?php if (!empty($error)): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login">Login</button>
    </form>

    <a href="<?= htmlspecialchars($google_login_url) ?>" class="google-btn">
      <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google Logo">
      Login dengan Google
    </a>

    <a href="index.php" class="back-home">← Kembali ke Beranda</a>
  </div>
</body>
</html>