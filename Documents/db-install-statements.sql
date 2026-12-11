CREATE DATABASE IF NOT EXISTS cpit405_labs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cpit405_labs;
CREATE TABLE IF NOT EXISTS products (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, price DECIMAL(10,2) UNSIGNED NOT NULL, quantity INT UNSIGNED NOT NULL DEFAULT 0);
INSERT INTO products (id,name,price,quantity) VALUES (1,'Oil filter',35.00,20),(2,'Brake pads',180.00,12),(3,'Air filter',55.00,15) ON DUPLICATE KEY UPDATE name=VALUES(name),price=VALUES(price),quantity=VALUES(quantity);
