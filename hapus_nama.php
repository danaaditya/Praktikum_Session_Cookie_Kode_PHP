<?php
setcookie('nama_pengunjung', '', time()-3600, '/');
header('Location: sapaan.php'); exit;
