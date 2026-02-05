-- Laboratorio 2: Datos para Dashboard (links + users)
-- Ejecutar en phpMyAdmin (BD: bd_web)
-- Crea tablas si no existen y agrega datos de ejemplo.

CREATE DATABASE IF NOT EXISTS bd_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_web;

CREATE TABLE IF NOT EXISTS links (
  id INT AUTO_INCREMENT PRIMARY KEY,
  url VARCHAR(255) NOT NULL UNIQUE,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos de ejemplo (si ya existen, se ignoran por UNIQUE)
INSERT IGNORE INTO links (url, description) VALUES
('https://google.com', 'Buscador web'),
('https://github.com', 'Plataforma de repositorios'),
('https://www.php.net/manual/es/', 'Manual oficial de PHP');

INSERT IGNORE INTO users (email) VALUES
('usuario1@demo.com'),
('usuario2@demo.com'),
('usuario3@demo.com');
