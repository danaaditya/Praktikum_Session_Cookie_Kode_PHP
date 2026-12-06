<?php
require __DIR__.'/db.php';
require __DIR__.'/auth.php';
ini_set('session.use_strict_mode','1');
session_start();
if (!empty($_SESSION['login'])) {
  if (isset($_SESSION['last']) && time()-$_SESSION['last']>900) {
    $_SESSION=[]; session_destroy(); header('Location: login.php?expired=1'); exit;
  }
  $_SESSION['last']=time();
}
