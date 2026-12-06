<?php
session_start();
$_SESSION['kunjungan'] = ($_SESSION['kunjungan'] ?? 0) + 1;
$jumlah = (int) $_SESSION['kunjungan'];
if (isset($_POST['reset'])) {
    $_SESSION['kunjungan'] = 0;
    header('Location: counter.php');
    exit;
}
?>
<!doctype html><html lang="id"><meta charset="utf-8">
<h2>Counter Kunjungan</h2>
<p>Anda mengunjungi halaman ini <?= $jumlah ?> kali.</p>
<form method="post"><button name="reset" value="1">Reset counter</button></form>
<a href="../index.php">Menu</a></html>
