<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';
include __DIR__ . '/config/koneksi.php';

// Konfigurasi Google OAuth
$client = new Google\Client();
$client->setClientId('996502855985-gkktdnm1p4rj3e95h795snapapu9lqsg.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/website_interaktif/google-callback.php');
$client->addScope("email");
$client->addScope("profile");

try {
    // Validasi code dari Google
    if (!isset($_GET['code'])) {
        throw new Exception("Kode autentikasi tidak ditemukan.");
    }

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (!$token || isset($token['error'])) {
        $err = $token['error_description'] ?? $token['error'] ?? 'unknown';
        throw new Exception("Gagal mengambil token: " . $err);
    }

    $client->setAccessToken($token);

    $oauth = new Google\Service\Oauth2($client);
    $userInfo = $oauth->userinfo->get();

    $email = $userInfo->email ?? '';
    $name  = $userInfo->name ?? '';
    $avatar = $userInfo->picture ?? '';

    if (empty($email)) {
        throw new Exception("Email tidak ditemukan di akun Google.");
    }

    if (!($conn instanceof mysqli)) {
        throw new Exception("Koneksi database gagal. Periksa file koneksi.");
    }

    // === Tentukan role ===
    $admin_emails = [
        'adityaranggajuliyanto@gmail.com' // admin utama
    ];
    $role = in_array($email, $admin_emails) ? 'admin' : 'user';

    // === Cek user sudah ada atau belum ===
    $stmt = $conn->prepare("SELECT id, role, avatar FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        // User sudah ada → update info
        $user = $res->fetch_assoc();

        // Update role jika berubah
        if ($user['role'] !== $role || empty($user['avatar'])) {
            $update = $conn->prepare("UPDATE users SET role = ?, avatar = ? WHERE email = ?");
            $update->bind_param("sss", $role, $avatar, $email);
            $update->execute();
            $update->close();
        }
    } else {
        // User baru → insert
        $insert = $conn->prepare("
            INSERT INTO users (username, email, name, avatar, role, login_method, created_at)
            VALUES (?, ?, ?, ?, ?, 'google', NOW())
        ");
        $insert->bind_param("sssss", $email, $email, $name, $avatar, $role);
        $insert->execute();
        $insert->close();
    }
    $stmt->close();

    // === Set session login ===
    $_SESSION['username'] = $email;
    $_SESSION['email'] = $email;
    $_SESSION['name'] = $name;
    $_SESSION['avatar'] = $avatar;
    $_SESSION['role'] = $role;
    $_SESSION['login_method'] = 'google';

    // === Redirect berdasarkan role ===
    if ($role === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;

} catch (Exception $e) {
    echo "<div style='font-family:Arial,sans-serif; text-align:center; margin-top:50px'>";
    echo "<h2>Login Google Gagal ⚠️</h2>";
    echo "<p style='color:#dc2626'>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='login.php'>⬅️ Kembali ke Halaman Login</a></p>";
    echo "</div>";
}
?>