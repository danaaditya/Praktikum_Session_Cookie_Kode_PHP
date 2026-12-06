<?php
if (isset($_POST['reset'])) {
    setcookie('tema', '', time()-3600, '/');
    header('Location: tema.php'); exit;
}
if (isset($_POST['tema']) && in_array($_POST['tema'], ['terang','gelap'], true)) {
    setcookie('tema', $_POST['tema'], [
      'expires'=>time()+30*24*60*60, 'path'=>'/', 'secure'=>false,
      'httponly'=>true, 'samesite'=>'Lax'
    ]);
    header('Location: tema.php'); exit;
}
$tema = $_COOKIE['tema'] ?? 'terang';
$bg = $tema === 'gelap' ? '#222' : '#fff';
$fg = $tema === 'gelap' ? '#fff' : '#222';
?>
<!doctype html><html lang="id"><meta charset="utf-8"><body style="background:<?= $bg ?>;color:<?= $fg ?>;font-family:Arial;padding:30px">
<h2>Pengaturan Tema</h2><p>Tema aktif: <?= htmlspecialchars($tema) ?></p>
<form method="post"><button name="tema" value="terang">Tema terang</button>
<button name="tema" value="gelap">Tema gelap</button>
<button name="reset" value="1">Reset cookie</button></form>
<p><a href="halaman_lain.php">Buka halaman lain</a></p><a href="../index.php">Menu</a></body></html>
