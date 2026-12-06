<?php
function wajibLogin(): void {
  if (empty($_SESSION['login'])) {
    header('Location: login.php'); exit;
  }
}
function wajibRole(array $boleh): void {
  wajibLogin();
  if (!in_array($_SESSION['role'] ?? '', $boleh, true)) {
    http_response_code(403);
    exit('403 - Akses ditolak. Role Anda tidak memiliki izin.');
  }
}
