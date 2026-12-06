<?php
// SIMULASI KODE RENTAN DARI SLIDE. Gunakan hanya di localhost untuk kegiatan audit.
// Jangan masukkan password asli.
session_start();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (($_POST['user'] ?? '') == 'admin' && ($_POST['pass'] ?? '') == '123') {
    $_SESSION['login']=true;
    setcookie('role','admin',time()+86400*365); // role di cookie dapat dimanipulasi
    echo 'Login demo berhasil. ';
  } else echo 'Login gagal. ';
}
$nama = $_GET['nama'] ?? 'Pengunjung';
echo 'Halo '.$nama; // output tidak di-escape: contoh XSS
?>
<form method="post"><input name="user" placeholder="user"><input name="pass" placeholder="pass"><button>Uji kode rentan</button></form>
<p>Contoh ini sengaja tidak aman untuk dianalisis. Jangan dipasang online.</p>
<a href="audit_aman.php">Lihat perbaikan</a>
