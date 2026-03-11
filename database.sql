-- Base de datos para WMS ZOFRATACNA
-- Motor: MySQL/MariaDB

CREATE DATABASE IF NOT EXISTS wms_zofratacna;
USE wms_zofratacna;

-- Tabla de Clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ruc VARCHAR(11) UNIQUE NOT NULL,
    razon_social VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Productos/Mercadería
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    tipo ENUM('General', 'Perecible', 'Peligrosa', 'Valorada') DEFAULT 'General',
    unidad_medida VARCHAR(20) DEFAULT 'UND',
    stock_minimo INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Zonas de Almacén
CREATE TABLE IF NOT EXISTS zonas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Ubicaciones (Bins)
CREATE TABLE IF NOT EXISTS ubicaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zona_id INT,
    pasillo VARCHAR(20),
    nivel VARCHAR(20),
    columna VARCHAR(20),
    codigo_ubicacion VARCHAR(50) UNIQUE NOT NULL, -- Ej: ZONA-A-P02-N03
    estado ENUM('Vacío', 'Parcial', 'Lleno', 'Mantenimiento') DEFAULT 'Vacío',
    FOREIGN KEY (zona_id) REFERENCES zonas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Manifiestos / Documentos de Ingreso
CREATE TABLE IF NOT EXISTS manifiestos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nro_manifiesto VARCHAR(50) UNIQUE NOT NULL,
    nro_ingreso VARCHAR(50) UNIQUE,
    doc_aduanero VARCHAR(50), -- DAM / DUA
    cliente_id INT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    rol ENUM('Admin', 'Supervisor', 'Operador') DEFAULT 'Operador',
    email VARCHAR(100),
    avatar_url VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Inventario (Stock actual por ubicación)
CREATE TABLE IF NOT EXISTS inventario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT,
    ubicacion_id INT,
    manifiesto_id INT,
    cantidad INT NOT NULL DEFAULT 0,
    fecha_ultima_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (ubicacion_id) REFERENCES ubicaciones(id),
    FOREIGN KEY (manifiesto_id) REFERENCES manifiestos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Movimientos (Logs/Auditoría)
CREATE TABLE IF NOT EXISTS movimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_movimiento ENUM('Ingreso', 'Salida', 'Reubicación') NOT NULL,
    producto_id INT,
    cantidad INT NOT NULL,
    origen_id INT, -- Referencia a ubicaciones.id (NULL si es Ingreso)
    destino_id INT, -- Referencia a ubicaciones.id (NULL si es Salida)
    usuario_id INT,
    manifiesto_id INT,
    fecha_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    observaciones TEXT,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (origen_id) REFERENCES ubicaciones(id),
    FOREIGN KEY (destino_id) REFERENCES ubicaciones(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (manifiesto_id) REFERENCES manifiestos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Sincronización SIIGO
CREATE TABLE IF NOT EXISTS sincronizacion_siigo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nro_documento VARCHAR(50) NOT NULL, -- FAC, NCR, etc.
    tipo_documento VARCHAR(50),
    monto DECIMAL(15,2),
    estado ENUM('Pendiente', 'Sincronizado', 'Error') DEFAULT 'Pendiente',
    mensaje_error TEXT,
    fecha_emision DATETIME,
    fecha_sincronizacion DATETIME,
    manifiesto_id INT,
    FOREIGN KEY (manifiesto_id) REFERENCES manifiestos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserción de datos iniciales para pruebas
INSERT INTO zonas (nombre, descripcion) VALUES 
('Zona A', 'Mercancía General'),
('Zona B', 'Electrónicos'),
('Zona C', 'Carga Pesada'),
('Zona D', 'Perecibles');

INSERT INTO usuarios (username, password, nombre_completo, rol) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 'Admin'),
('jperez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan Pérez', 'Operador');
