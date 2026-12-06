<?php
session_start();
$pesan='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  // Contoh demonstrasi: di aplikasi nyata verifikasi dilakukan ke database.
  $user=trim($_POST['user'] ?? '');
  $pass=$_POST['pass'] ?? '';
  $hashDemo=password_hash('123', PASSWORD_DEFAULT);
  if ($user==='admin' && password_verify($pass,$hashDemo)) {
    session_regenerate_id(true);
    $_SESSION['login']=true;
    $_SESSION['role']='admin'; // role disimpan di server, bukan cookie
    $pesan='Login demo berhasil.';
  } else $pesan='Login gagal.';
}
$nama=htmlspecialchars($_GET['nama'] ?? 'Pengunjung', ENT_QUOTES, 'UTF-8');
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Contoh Perbaikan Audit</h2>
<p><?= htmlspecialchars($pesan,ENT_QUOTES,'UTF-8') ?></p><p>Halo <?= $nama ?></p>
<form method="post"><input name="user" placeholder="Username"><input type="password" name="pass" placeholder="Password"><button>Login demo</button></form>
<p>Catatan: password_hash di contoh ini dibuat saat request hanya untuk demonstrasi. Sistem nyata menyimpan hash saat registrasi di database.</p>
<a href="../index.php">Menu</a></html>
