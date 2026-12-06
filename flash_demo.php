<?php
session_start();
// Demo login sederhana: username=mahasiswa dan password=12345
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === 'mahasiswa' && $pass === '12345') {
        $_SESSION['flash'] = 'Login berhasil.';
    } else {
        $_SESSION['flash'] = 'Login gagal. Periksa username dan password.';
    }
    header('Location: flash_demo.php'); exit;
}
$pesan = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']); // pesan hanya tampil satu kali
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Flash Message</h2>
<?php if ($pesan !== ''): ?><p><b><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></b></p><?php endif; ?>
<form method="post">
<input name="username" placeholder="Username" required>
<input name="password" type="password" placeholder="Password" required>
<button>Login</button></form>
<p>Akun demo: mahasiswa / 12345</p><a href="../index.php">Menu</a></html>
