<?php
require __DIR__.'/db.php';
$akun = [
 ['admin', 'admin123', 'admin'],
 ['editor', 'editor123', 'editor'],
 ['viewer', 'viewer123', 'viewer']
];
$stmt=$pdo->prepare("INSERT INTO users(username,password,role) VALUES(?,?,?) ON DUPLICATE KEY UPDATE password=VALUES(password), role=VALUES(role)");
foreach($akun as $a) $stmt->execute([$a[0],password_hash($a[1],PASSWORD_DEFAULT),$a[2]]);
echo "Data akun demo berhasil dibuat. Hapus atau batasi akses file seed.php setelah digunakan.";
