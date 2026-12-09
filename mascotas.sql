CREATE DATABASE IF NOT EXISTS mascotas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mascotas;

DROP TABLE IF EXISTS mascota;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('USER', 'ADMIN') DEFAULT 'USER',
    estado ENUM('ACTIVO', 'SUSPENDIDO') DEFAULT 'ACTIVO',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mascota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tipo ENUM('PERDIDO', 'ADOPCION') NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    especie VARCHAR(50) NOT NULL,
    tamano VARCHAR(50) NOT NULL,
    ubicacion VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha DATETIME NOT NULL,
    imagen VARCHAR(255) NULL,
    estatus ENUM('ACTIVO', 'RESUELTO', 'ELIMINADO') DEFAULT 'ACTIVO',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mascota_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario Administrador inicial de prueba (correo: admin@redmascotas.com, contraseña: Admin123)
INSERT INTO usuarios (nombre, email, password, rol, estado)
VALUES (
    'Administrador',
    'admin@redmascotas.com',
    '$2y$10$64QxxCmUDjBtt37rA411UeIlx5qVe335ih2bDyUdkQ1Mrnn7CgjE.',
    'ADMIN',
    'ACTIVO'
);
