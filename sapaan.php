<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nama = mb_substr($nama, 0, 50);
    setcookie('nama_pengunjung', $nama, [
      'expires'=>time()+30*24*60*60, 'path'=>'/', 'secure'=>false,
      'httponly'=>true, 'samesite'=>'Lax'
    ]);
    header('Location: sapaan.php'); exit;
}
$nama = $_COOKIE['nama_pengunjung'] ?? '';
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Sapaan Pengunjung</h2>
<?php if ($nama !== ''): ?>
<p>Selamat datang kembali, <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?><p>Silakan masukkan nama.</p><?php endif; ?>
<form method="post"><input name="nama" maxlength="50" required placeholder="Nama pengunjung"><button>Simpan nama</button></form>
<a href="hapus_nama.php">Hapus nama tersimpan</a><p><a href="../index.php">Menu</a></p></html>
