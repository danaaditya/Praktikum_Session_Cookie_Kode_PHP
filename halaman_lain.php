<?php
$tema = $_COOKIE['tema'] ?? 'terang';
$gelap = $tema === 'gelap';
?>
<!doctype html><html lang="id"><meta charset="utf-8">
<body style="font-family:Arial;padding:30px;background:<?= $gelap?'#222':'white' ?>;color:<?= $gelap?'white':'#222' ?>">
<h2>Halaman Lain</h2><p>Halaman ini membaca cookie tema dari halaman sebelumnya.</p>
<a style="color:inherit" href="tema.php">Kembali</a></body></html>
