<?php
require __DIR__.'/config.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u==='mahasiswa' && $p==='12345') {
        session_regenerate_id(true);
        $_SESSION['login']=true;
        $_SESSION['user']=$u;
        $_SESSION['last_activity']=time();
        $_SESSION['ua_hash']=hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        header('Location: dashboard.php'); exit;
    }
    $_SESSION['flash']='Login gagal.';
    header('Location: login.php'); exit;
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Login Latihan 4</h2>
<?php if(isset($_GET['expired'])): ?><p>Sesi Anda berakhir.</p><?php endif; ?>
<?php if(isset($_GET['fingerprint'])): ?><p>Sesi dihentikan karena User-Agent berubah.</p><?php endif; ?>
<?php if($flash): ?><p><?= htmlspecialchars($flash) ?></p><?php endif; ?>
<form method="post"><input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required><button>Login</button></form>
<p>Akun demo: mahasiswa / 12345</p><a href="../index.php">Menu</a></html>
