-- Script de Base de Datos para el Laboratorio CRUD de Productos

CREATE DATABASE IF NOT EXISTS bd_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_web;


CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10, 2) NOT NULL,
  sku VARCHAR(100) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO products (name, description, price, sku) VALUES
('Teclado mecánico', 'Teclado con switches azules y retroiluminación.', 49.99, 'KB-001'),
('Mouse gamer', 'Mouse con 6 botones programables y sensor óptico.', 19.50, 'MS-010'),
('Audífonos', 'Audífonos con micrófono y cancelación básica de ruido.', 29.90, 'HP-123');
