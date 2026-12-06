<?php require __DIR__.'/guard.php'; wajibRole(['admin','editor','viewer']); ?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Beranda</h2>
<p>Selamat datang <?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>).</p>
<p>Semua role yang berhasil login dapat melihat beranda.</p>
<ul><li><a href="editor.php">Halaman Editor</a></li><li><a href="admin.php">Halaman Admin</a></li></ul>
<a href="logout.php">Logout</a></html>
