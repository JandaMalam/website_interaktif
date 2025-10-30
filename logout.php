<?php
session_start();

// Hapus semua variabel session
$_SESSION = [];

// Hancurkan session sepenuhnya
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Jika login via Google, revoke token jika ada
if (isset($_SESSION['login_method']) && $_SESSION['login_method'] === 'google') {
    require_once _DIR_ . '/vendor/autoload.php';

    $client = new Google\Client();
    $client->setClientId('996502855985-gkktdnm1p4rj3e95h795snapapu9lqsg.apps.googleusercontent.com');
    $client->setClientSecret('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');

    // Coba revoke token jika masih tersimpan
    if (isset($_SESSION['access_token'])) {
        $client->revokeToken($_SESSION['access_token']);
    }
}

// Redirect ke halaman login utama
header("Location: login.php");
exit;
?>