<?php
if (isset($_POST['setuju'])) {
    setcookie('consent', 'yes', [
      'expires'=>time()+365*24*60*60, 'path'=>'/', 'secure'=>false,
      'httponly'=>true, 'samesite'=>'Lax'
    ]);
    header('Location: consent.php'); exit;
}
$setuju = ($_COOKIE['consent'] ?? '') === 'yes';
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Banner Persetujuan</h2>
<?php if (!$setuju): ?>
<div style="padding:15px;background:#eee;border:1px solid #999">
<p>Contoh banner persetujuan penggunaan cookie.</p>
<form method="post"><button name="setuju" value="1">Setuju</button></form>
</div>
<?php else: ?><p>Terima kasih. Persetujuan telah tersimpan.</p><?php endif; ?>
<a href="../index.php">Menu</a></html>
