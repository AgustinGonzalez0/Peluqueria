CREATE DATABASE IF NOT EXISTS peluqueria CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE peluqueria;


CREATE TABLE IF NOT EXISTS turnos (
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100) NOT NULL,
telefono VARCHAR(30) NOT NULL,
fecha DATE NOT NULL,
hora TIME NOT NULL,
servicio VARCHAR(60) NOT NULL,
UNIQUE KEY uniq_turno (fecha, hora)
) ENGINE=InnoDB;