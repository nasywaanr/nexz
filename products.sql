-- SQL untuk database product_management
CREATE DATABASE IF NOT EXISTS product_management DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE product_management;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL
);

-- Data contoh
INSERT INTO products (name, price, stock) VALUES
('Laptop Lenovo ThinkPad', 12500000.00, 10),
('Mouse Logitech Wireless', 250000.00, 50),
('Keyboard Mechanical RGB', 750000.00, 20),
('Monitor 24 Inch Full HD', 1800000.00, 15);
