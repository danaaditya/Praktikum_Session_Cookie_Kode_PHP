<?php
$n = isset($_COOKIE['login_count']) ? (int)$_COOKIE['login_count'] + 1 : 1;
setcookie('login_count', (string)$n, [
  'expires'=>time()+30*24*60*60, 'path'=>'/', 'secure'=>false,
  'httponly'=>true, 'samesite'=>'Lax'
]);
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Counter Login dengan Cookie</h2>
<p>Anda sudah membuka halaman ini sebanyak <?= $n ?> kali berdasarkan cookie browser.</p>
<p>Cookie dapat diubah oleh pengguna, sehingga hitungan ini hanya demonstrasi dan bukan catatan yang akurat untuk keperluan penting.</p>
<a href="reset_counter_cookie.php">Reset counter</a><p><a href="index.php">Menu</a></p></html>
