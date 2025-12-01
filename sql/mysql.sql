CREATE DATABASE IF NOT EXISTS contable CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contable;
CREATE TABLE usuarios(id INT AUTO_INCREMENT PRIMARY KEY,usuario VARCHAR(50) UNIQUE,clave VARCHAR(255),rol VARCHAR(30));
INSERT INTO usuarios(usuario,clave,rol)VALUES('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');
