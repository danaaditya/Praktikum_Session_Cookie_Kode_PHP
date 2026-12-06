<?php
require __DIR__.'/db.php';
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>false,'httponly'=>true,'samesite'=>'Lax']);
session_start();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare("SELECT username,password,role FROM users WHERE username=?");
  $stmt->execute([trim($_POST['username'] ?? '')]);
  $u=$stmt->fetch();
  if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
    session_regenerate_id(true);
    $_SESSION['login']=true; $_SESSION['user']=$u['username']; $_SESSION['role']=$u['role'];
    $_SESSION['last']=time();
    header('Location: beranda.php'); exit;
  }
  $error='Login gagal. Periksa data akun.';
}
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Login RBAC</h2>
<?php if(isset($error)): ?><p><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post"><input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required><button>Login</button></form>
<p>Jalankan seed.php sekali sebelum login.</p><a href="../index.php">Menu</a></html>
