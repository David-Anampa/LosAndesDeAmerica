

CREATE DATABASE IF NOT EXISTS `los_andes_wms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE `los_andes_wms`;

-- 1. TABLA: usuarios (Administradores y Almaceneros)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nombre_completo` VARCHAR(100) NOT NULL,
  `rol` ENUM('admin', 'almacenero') NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 2. TABLA: almacenes (Almacenes Físicos A, B, C, D)
CREATE TABLE IF NOT EXISTS `almacenes` (
  `codigo` CHAR(1) PRIMARY KEY NOT NULL,
  `nombre` VARCHAR(50) NOT NULL,
  `descripcion` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 3. TABLA: clientes (Importadores aduaneros de Zofratacna)
CREATE TABLE IF NOT EXISTS `clientes` (
  `ruc` CHAR(11) PRIMARY KEY NOT NULL,
  `razon_social` VARCHAR(150) NOT NULL,
  `contacto` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 4. TABLA: celdas (El Plano 2D interactivo del Almacén)
-- Coordenadas: fila (A-E), sub_fila (0-3), columna (0-13)
CREATE TABLE IF NOT EXISTS `celdas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `almacen_codigo` CHAR(1) NOT NULL,
  `fila` CHAR(1) NOT NULL,
  `sub_fila` INT NOT NULL,
  `columna` INT NOT NULL,
  `status` ENUM('libre', 'parcial', 'lleno', 'vacio') DEFAULT 'libre',
  `cliente_ruc` CHAR(11) DEFAULT NULL,
  `producto` VARCHAR(150) DEFAULT NULL,
  `cantidad` INT DEFAULT 0,
  `tipo_carga` VARCHAR(50) DEFAULT 'Pallet Estándar',
  `fecha_arriendo` DATE DEFAULT NULL,
  `vencimiento_arriendo` DATE DEFAULT NULL,
  UNIQUE KEY `coordenada_unica` (`almacen_codigo`, `fila`, `sub_fila`, `columna`),
  CONSTRAINT `fk_celdas_almacen` FOREIGN KEY (`almacen_codigo`) REFERENCES `almacenes` (`codigo`) ON DELETE CASCADE,
  CONSTRAINT `fk_celdas_cliente` FOREIGN KEY (`cliente_ruc`) REFERENCES `clientes` (`ruc`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 5. TABLA: arribos (Planificación de Arribos Programados / Inicio Admin)
CREATE TABLE IF NOT EXISTS `arribos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cliente_ruc` CHAR(11) NOT NULL,
  `manifiesto` VARCHAR(50) UNIQUE NOT NULL,
  `embarcacion` VARCHAR(150) DEFAULT NULL,
  `eta` DATETIME NOT NULL,
  `sku` VARCHAR(100) NOT NULL,
  `cantidad` INT NOT NULL,
  `estado` ENUM('alta_mar', 'aduana', 'camino', 'recibido') DEFAULT 'alta_mar',
  `documento` VARCHAR(255) DEFAULT NULL,
  `operador_asignado_id` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_arribos_cliente` FOREIGN KEY (`cliente_ruc`) REFERENCES `clientes` (`ruc`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 6. TABLA: tareas (Encargos y Tareas para los Operarios)
CREATE TABLE IF NOT EXISTS `tareas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `producto` VARCHAR(150) NOT NULL,
  `sku` VARCHAR(100) NOT NULL,
  `cantidad` VARCHAR(50) NOT NULL,
  `tipo` ENUM('recepcion', 'despacho', 'reubicacion', 'auditoria') NOT NULL,
  `prioridad` ENUM('alta', 'media', 'baja') DEFAULT 'media',
  `origen` VARCHAR(100) NOT NULL,
  `dest` VARCHAR(100) NOT NULL,
  `estado` ENUM('pendiente', 'proceso', 'completado') DEFAULT 'pendiente',
  `operador_id` INT NOT NULL,
  `supervisor_id` INT NOT NULL,
  `hora` TIME NOT NULL,
  `desc` TEXT NOT NULL,
  `notas` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_tareas_operador` FOREIGN KEY (`operador_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tareas_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 7. TABLA: historial_movimientos (Log de actividades para reportes)
CREATE TABLE IF NOT EXISTS `historial_movimientos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `operador_id` INT NOT NULL,
  `tipo` ENUM('ingreso', 'salida', 'reubicacion', 'auditoria', 'stock') NOT NULL,
  `seccion` VARCHAR(100) NOT NULL,
  `descripcion` TEXT NOT NULL,
  `fecha_hora` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_historial_operador` FOREIGN KEY (`operador_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 8. TABLA: inventario_registros (Registros de Inventario Diarios)
CREATE TABLE IF NOT EXISTS `inventario_registros` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `producto` VARCHAR(150) NOT NULL,
  `cliente_ruc` CHAR(11) NOT NULL,
  `embarcacion` VARCHAR(100) DEFAULT NULL,
  `fecha` DATE NOT NULL,
  `turno` VARCHAR(20) NOT NULL,
  `rango_hora` VARCHAR(50) NOT NULL,
  `documento` VARCHAR(255) DEFAULT NULL,
  `operador_asignado_id` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_inv_reg_cliente` FOREIGN KEY (`cliente_ruc`) REFERENCES `clientes` (`ruc`) ON DELETE CASCADE,
  CONSTRAINT `fk_inv_reg_operador` FOREIGN KEY (`operador_asignado_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


-- A. Semilla de Usuarios
-- Claves en texto plano para desarrollo: 
-- admin -> 'admin123' (hash: $2y$10$U3m1yC2YF7CptfK3b8jHdeVskpUshJmQjK2U7.85nU60K95wK7hXm)
-- almacenero -> 'juan123' (hash: $2y$10$42K5l8vS9XhK5n2o3s6pU.m1kE2pQsJ3t.b6xU7n2K9vDq8s3v3vW)
INSERT INTO `usuarios` (`id`, `username`, `password`, `nombre_completo`, `rol`, `avatar`) VALUES
(1, 'admin', '$2y$10$RMkQqP2mRwIJkHAa2/4rOuCBEBFDN4NLbYsxRJ9ncY9YD3Rq27F9q', 'Adm. Central', 'admin', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=100&q=80'),
(2, 'almacenero', '$2y$10$zPhyyWDwJMwS7Cw7/2yZ0OdQEr1zWrG/446pB0l7gd4EGiU9HsnfW', 'Op. Juan Pérez', 'almacenero', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80'),
(3, 'ricardoj', '$2y$10$zPhyyWDwJMwS7Cw7/2yZ0OdQEr1zWrG/446pB0l7gd4EGiU9HsnfW', 'Ricardo Jara', 'almacenero', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80'),
(4, 'mariac', '$2y$10$zPhyyWDwJMwS7Cw7/2yZ0OdQEr1zWrG/446pB0l7gd4EGiU9HsnfW', 'María Castro', 'almacenero', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80'),
(5, 'victorp', '$2y$10$zPhyyWDwJMwS7Cw7/2yZ0OdQEr1zWrG/446pB0l7gd4EGiU9HsnfW', 'Víctor Pena', 'almacenero', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80');

-- B. Semilla de Almacenes
INSERT INTO `almacenes` (`codigo`, `nombre`, `descripcion`) VALUES
('A', 'Almacén Principal A', 'Zona de estiba de equipos electrónicos de alta gama'),
('B', 'Almacén Principal B', 'Depósito general de cables y rollos industriales'),
('C', 'Almacén Principal C', 'Zona de repuestos de fragilidad automotriz'),
('D', 'Almacén Principal D', 'Depósito secundario de suministros generales');

-- C. Semilla de Clientes
INSERT INTO `clientes` (`ruc`, `razon_social`, `contacto`) VALUES
('20504030201', 'ALMACENES DEL SUR S.A.C.', 'Carlos Mendieta'),
('20112233445', 'LOGISTICA INTEGRAL PERÚ', 'María de la Cruz'),
('20887766554', 'IMPORTACIONES ANDINAS E.I.R.L.', 'Arturo Cáceres'),
('20334455667', 'SAMSUNG CORP. SUCURSAL SUR', 'Yoon Kim');

-- D. Semilla de Arribos (Inicio Admin)
INSERT INTO `arribos` (`id`, `cliente_ruc`, `manifiesto`, `eta`, `sku`, `cantidad`, `estado`) VALUES
(1, '20887766554', 'MAN-2026-00452', '2026-05-24 16:30:00', 'Televisores OLED 65\"', 200, 'camino'),
(2, '20504030201', 'MAN-2026-00449', '2026-05-25 08:00:00', 'Cables UTP Cat6 Bobinas', 120, 'aduana'),
(3, '20112233445', 'MAN-2026-00445', '2026-05-26 14:45:00', 'Repuestos Automotrices', 45, 'alta_mar'),
(4, '20504030201', 'MAN-2026-00438', '2026-05-27 10:00:00', 'Papelería y Suministros', 12, 'alta_mar');

-- E. Semilla de Tareas (Encargos)
INSERT INTO `tareas` (`id`, `producto`, `sku`, `cantidad`, `tipo`, `prioridad`, `origen`, `dest`, `estado`, `operador_id`, `supervisor_id`, `hora`, `desc`, `notas`) VALUES
(1, 'Televisores LED 55\"', 'HN-55LED-TV', '150 unidades', 'recepcion', 'alta', 'Contenedor #420', 'Almacén A - Celda A01-05', 'pendiente', 2, 1, '10:45:00', 'Descargar lote de 150 Televisores LED 55\" importados de Hainei. Verificar sellos, comprobar caja exterior y registrar ubicación física.', ''),
(2, 'Cables Cat6 (Red)', 'HN-CAT6-CAB', '80 rollos', 'reubicacion', 'media', 'Almacén B - B12-L3', 'Almacén C - C04-R2', 'proceso', 3, 1, '09:30:00', 'Mover 80 rollos de cables Cat6 desde Almacén B a ubicación C04 derecha 2 para liberar pasillo de tránsito.', 'Primeros 40 rollos trasladados.'),
(3, 'Repuestos Automotrices', 'GT-AUTO-PARTS', '12 paletas', 'despacho', 'alta', 'Almacén C - C03-12', 'Camión Placa ABC-123', 'pendiente', 3, 1, '08:15:00', 'Consolidar y cargar 12 paletas en camión. Cruzar contra Manifiesto DS-3390 antes del despacho.', ''),
(4, 'Suministros de Oficina', 'SO-GEN-VAR', '1 lote general', 'auditoria', 'baja', 'Almacén G - G01-03', 'Ubicación Actual', 'completado', 2, 1, '07:00:00', 'Realizar conteo físico de suministros generales. Anotar discrepancias en reportes de oficina.', 'Conteo completado. 2 cajas menos de bolígrafos reportadas.');

-- F. Semilla de Historial (Timeline)
INSERT INTO `historial_movimientos` (`id`, `operador_id`, `tipo`, `seccion`, `descripcion`, `fecha_hora`) VALUES
(1, 3, 'stock', 'Principal - B', 'Ricardo Jara completó el inventariado de bobinas de red.', DATE_SUB(NOW(), INTERVAL 2 MINUTE)),
(2, 4, 'ingreso', 'Secundario Norte - A', 'María Castro inició el ingreso de bultos del producto Cables Cat6.', DATE_SUB(NOW(), INTERVAL 17 MINUTE)),
(3, 5, 'salida', 'Principal - D', 'Víctor Pena despachó y liberó lote de repuestos automotrices.', DATE_SUB(NOW(), INTERVAL 32 MINUTE)),
(4, 3, 'reubicacion', 'Secundario Este - A', 'Ricardo Jara completó el reordenamiento de estantería sector A.', DATE_SUB(NOW(), INTERVAL 57 MINUTE));

-- G. Semilla de Celdas (Coordenadas Aleatorias de Celdas)
-- Habilitaremos celdas en el Almacén A para demostración del plano
INSERT INTO `celdas` (`almacen_codigo`, `fila`, `sub_fila`, `columna`, `status`, `cliente_ruc`, `producto`, `cantidad`, `tipo_carga`, `fecha_arriendo`, `vencimiento_arriendo`) VALUES
('A', 'A', 0, 4, 'lleno', '20504030201', 'Televisores LED 55\"', 150, 'Pallet Estándar', '2026-01-10', '2026-12-10'),
('A', 'A', 0, 0, 'parcial', '20334455667', 'Pantallas LED Samsung', 180, 'Cajas Sueltas', '2026-02-15', '2027-02-15'),
('A', 'C', 1, 7, 'lleno', '20112233445', 'Cables Cat6 Bobinas', 320, 'Pallet Estándar', '2026-03-01', '2026-09-01'),
('A', 'E', 3, 2, 'libre', NULL, '', 0, 'Pallet Estándar', NULL, NULL),
('A', 'B', 1, 10, 'libre', NULL, '', 0, 'Pallet Estándar', NULL, NULL);
