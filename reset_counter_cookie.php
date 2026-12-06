<?php
setcookie('login_count','',time()-3600,'/');
header('Location: counter_cookie.php'); exit;
