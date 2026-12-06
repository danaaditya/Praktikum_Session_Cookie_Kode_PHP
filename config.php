<?php
// Konfigurasi cookie session untuk localhost (HTTP).
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
  'lifetime'=>0, 'path'=>'/', 'secure'=>false,
  'httponly'=>true, 'samesite'=>'Lax'
]);
session_start();

function cekSesi(): void {
    if (empty($_SESSION['login'])) return;
    // Idle timeout 2 menit sesuai instruksi latihan.
    if (isset($_SESSION['last_activity']) && time()-$_SESSION['last_activity'] > 120) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php?expired=1'); exit;
    }
    $_SESSION['last_activity'] = time();

    // Fingerprint sederhana berdasarkan User-Agent.
    $uaHash = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    if (!isset($_SESSION['ua_hash']) || !hash_equals($_SESSION['ua_hash'], $uaHash)) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php?fingerprint=1'); exit;
    }
}
