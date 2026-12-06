CREATE DATABASE IF NOT EXISTS praktikum_session;
USE praktikum_session;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','viewer') NOT NULL
);
-- Password demo di-hash oleh PHP. Jalankan seed melalui rbac/seed.php setelah import.
