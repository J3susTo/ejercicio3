
CREATE DATABASE IF NOT EXISTS crud_db;
USE crud_db;


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    edad INT,
    contrasena VARCHAR(255) NOT NULL
);

-- Usuario 1: admin / contraseña123
INSERT INTO users (nombre, correo, edad, contrasena) VALUES 
('admin', 'admin@example.com', 30, '$2y$10$04i5m8g7j9k2l1p3o5q6r8s0t2u4v6w8y0z1x3c5v7b9n1m3o5p7');

-- Usuario 2: usuario1 / 123456
INSERT INTO users (nombre, correo, edad, contrasena) VALUES 
('usuario1', 'usuario1@example.com', 25, '$2y$10$a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6');

-- Usuario 3: usuario2 / password
INSERT INTO users (nombre, correo, edad, contrasena) VALUES 
('usuario2', 'usuario2@example.com', 35, '$2y$10$1q2w3e4r5t6y7u8i9o0p1l2k3j4h5g6f7d8s9a0z1x2c3v4b5n6m7');