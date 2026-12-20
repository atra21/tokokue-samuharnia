-- Database Samuharnia (MySQL / MariaDB). Import lewat phpMyAdmin.
CREATE DATABASE IF NOT EXISTS samuharnia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE samuharnia;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) DEFAULT '',
  price INT NOT NULL,
  emoji VARCHAR(8) DEFAULT '🍰',
  image VARCHAR(100) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  address TEXT NOT NULL,
  total INT NOT NULL,
  payment_method VARCHAR(50) DEFAULT NULL,
  proof VARCHAR(100) DEFAULT NULL,
  status ENUM('menunggu_pembayaran','menunggu_verifikasi','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  name VARCHAR(100) NOT NULL,
  price INT NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(50) PRIMARY KEY,
  v TEXT
);

INSERT INTO products (name, description, price, emoji) VALUES
('Kue Coklat','Lembut dengan ganache coklat',45000,'🍫'),
('Red Velvet','Krim keju manis',55000,'🍰'),
('Brownies','Fudgy dan legit',35000,'🟫'),
('Cupcake','Per buah, aneka topping',12000,'🧁'),
('Donat','Per buah, empuk',8000,'🍩'),
('Kue Tart Ulang Tahun','Bisa request tulisan',150000,'🎂');

INSERT INTO settings (k, v) VALUES
('wa','6281234567890'),
('bank','BCA'),
('rekening','1234567890'),
('atas_nama','Samuharnia');
-- Akun admin dibuat otomatis saat pertama kali membuka admin/login.php
-- (username: admin, password: admin123). Segera ganti setelah masuk.
