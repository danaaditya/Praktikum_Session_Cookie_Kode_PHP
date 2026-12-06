<?php
require __DIR__.'/config.php';
cekSesi();
if (empty($_SESSION['login'])) { header('Location: login.php'); exit; }
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Dashboard Latihan 4</h2>
<p>Login sebagai <?= htmlspecialchars($_SESSION['user']) ?>.</p>
<p>Idle timeout: 2 menit sejak aktivitas terakhir. Muat ulang halaman untuk memperbarui aktivitas.</p>
<p>Untuk menguji timeout, diamkan halaman lebih dari 2 menit lalu muat ulang.</p>
<p><a href="logout.php">Logout</a></p></html>
