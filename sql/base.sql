-- ==========================================================
-- GESTIÓN DE INCIDENCIAS
-- ==========================================================

DROP DATABASE IF EXISTS gestion_incidencias;
CREATE DATABASE gestion_incidencias;
USE gestion_incidencias;

-- 1. TABLA DE USUARIOS
CREATE TABLE usuarios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    rol ENUM('admin', 'tecnico', 'cliente_fijo') DEFAULT 'tecnico',
    activo BOOLEAN DEFAULT TRUE,
    isNuevo BOOLEAN DEFAULT TRUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=INNODB;

-- 2. TABLA DE INCIDENCIAS
CREATE TABLE incidencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_seguimiento VARCHAR(15) UNIQUE NOT NULL, 
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    resolucion TEXT NULL,
    ubicacion VARCHAR(255) NOT NULL,
    estado ENUM('pendiente', 'en_curso', 'finalizada') DEFAULT 'pendiente',
    prioridad ENUM ('baja', 'media', 'alta') DEFAULT 'media',
    dificultad ENUM ('baja', 'media', 'alta') DEFAULT NULL,
    id_tecnico INT NULL,
    usuario_id INT NULL, 
    nombre_contacto_publico VARCHAR(100) NULL,
    telefono_contacto_publico VARCHAR(100) NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (id_tecnico) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=INNODB;

-- 3. TABLA DE HISTORIAL DE INCIDENCIAS
CREATE TABLE historial_incidencias(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_incidencia INT NOT NULL,
    id_usuario INT NULL COMMENT 'El que realiza la accion (Admin/Tecnico)',
    id_tecnico_asignado INT NULL COMMENT 'El tecnico que queda asignado tras el cambio',
    estado_anterior ENUM('pendiente', 'en_curso', 'finalizada'),
    estado_nuevo ENUM('pendiente', 'en_curso', 'finalizada'),
    nota_tecnica TEXT NULL,
    resolucion_informe TEXT NULL ,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_incidencia) REFERENCES incidencias(id) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (id_tecnico_asignado) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=INNODB;

-- 4. TABLA DE LOGS DE WHATSAPP
CREATE TABLE whatsapp_logs(
    id INT AUTO_INCREMENT PRIMARY KEY,
    incidencias_id INT,
    telefono_destino VARCHAR(20),
    mensaje TEXT,
    destino ENUM('grupo', 'cliente') DEFAULT 'cliente',
    estado_envio ENUM('pendiente', 'exito', 'error') DEFAULT 'pendiente',
    fecha_envio TIMESTAMP NULL DEFAULT NULL, 
    FOREIGN KEY (incidencias_id) REFERENCES incidencias(id) ON DELETE CASCADE
) ENGINE=INNODB;

-- 5. TABLA DE ASIGNACIONES
CREATE TABLE asignacion_incidencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_incidencia INT NOT NULL,
    id_tecnico INT NOT NULL,
    fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY  (id_incidencia) REFERENCES incidencias(id) ON DELETE CASCADE,
    FOREIGN KEY (id_tecnico) REFERENCES usuarios (id) ON DELETE RESTRICT 
) ENGINE=INNODB;

-- 5. Usuarios -- Pass 123456
INSERT INTO usuarios (nombre, email, pass, telefono, rol) VALUES
('Everth Admin', 'admin@electricidad.com', '$2y$10$hyGXSqPLFHLK9ZsNGf9fK..27DIpbN.YGJNR79y6e7xJt01Q7DVlO', '600000001', 'admin'),
('Tecnico Juan', 'juan@tecnico.com', '$2y$10$hyGXSqPLFHLK9ZsNGf9fK..27DIpbN.YGJNR79y6e7xJt01Q7DVlO', '600000002', 'tecnico'),
('Tecnico Pedro', 'pedro@tecnico.com', '$2y$10$hyGXSqPLFHLK9ZsNGf9fK..27DIpbN.YGJNR79y6e7xJt01Q7DVlO', '600000003', 'tecnico'),
('Tecnica Maria', 'maria@tecnico.com', '$2y$10$hyGXSqPLFHLK9ZsNGf9fK..27DIpbN.YGJNR79y6e7xJt01Q7DVlO', '600000004', 'tecnico'),
('Comunidad Centro', 'centro@cliente.com', '$2y$10$hyGXSqPLFHLK9ZsNGf9fK..27DIpbN.YGJNR79y6e7xJt01Q7DVlO', '600000005', 'cliente_fijo'),
('Hotel Gran Via', 'hotel@cliente.com', '$2y$10$hyGXSqPLFHLK9ZsNGf9fK..27DIpbN.YGJNR79y6e7xJt01Q7DVlO', '600000006', 'cliente_fijo'),
('Restaurante Pepe', 'pepe@cliente.com', '$2y$10$hyGXSqPLFHLK9ZsNGf9fK..27DIpbN.YGJNR79y6e7xJt01Q7DVlO', '600000007', 'cliente_fijo');

-- Incidencias (Públicas de portal y de Clientes Fijos)
INSERT INTO incidencias (codigo_seguimiento, titulo, descripcion, ubicacion, estado, prioridad, id_tecnico, usuario_id, nombre_contacto_publico, telefono_contacto_publico) VALUES
('INC-001', 'Fallo de fase en portal', 'No hay luz en las zonas comunes del rellano 2.', 'Calle Mayor 15', 'en_curso', 'alta', 2, NULL, 'Luis Garcia', '611223344'),
('INC-002', 'Interfono no funciona', 'El timbre del 3B no abre la puerta de calle.', 'Av. Libertad 4', 'pendiente', 'media', NULL, NULL, 'Ana Lopez', '655443322'),
('INC-003', 'Cortocircuito cocina', 'Salto de diferenciales constante en cocina industrial.', 'Calle Pez 2 (Restaurante Pepe)', 'en_curso', 'alta', 3, 7, NULL, NULL),
('INC-004', 'Luz emergencia fundida', 'Sustitución de 4 luminarias de emergencia.', 'Gran Via 50 (Hotel)', 'finalizada', 'baja', 4, 6, NULL, NULL),
('INC-005', 'Averia ascensor (Eléctrica)', 'Fallo en el cuadro de maniobras del ascensor.', 'Calle Mayor 15', 'en_curso', 'alta', 2, NULL, 'Luis Garcia', '611223344'),
('INC-006', 'Revisión trimestral', 'Mantenimiento preventivo de cuadros eléctricos.', 'Plaza Central 1', 'finalizada', 'baja', 3, 5, NULL, NULL),
('INC-007', 'Farola parpadeando', 'Farola entrada principal parpadea por la noche.', 'Gran Via 50 (Hotel)', 'pendiente', 'baja', NULL, 6, NULL, NULL),
('INC-008', 'Enchufe quemado', 'Olor a quemado en toma de corriente despacho.', 'Calle Pez 2', 'pendiente', 'media', NULL, 7, NULL, NULL),
('INC-009', 'Bombillas fundidas pasillo', 'Cambiar 10 bombillas led pasillo común.', 'Calle Luna 10', 'finalizada', 'baja', 4, NULL, 'Carlos Saez', '677889900'),
('INC-010', 'Sin luz en garaje', 'Toda la planta -1 está a oscuras.', 'Av. Libertad 4', 'pendiente', 'alta', NULL, NULL, 'Portería', '600112233');

-- Historial de Asignaciones (Para que aparezcan en la tabla de asignaciones)
-- Incidencia 1 a Técnico 2
INSERT INTO asignacion_incidencias (id_incidencia, id_tecnico) VALUES (1, 2);
-- Incidencia 3 a Técnico 3
INSERT INTO asignacion_incidencias (id_incidencia, id_tecnico) VALUES (3, 3);
-- Incidencia 4 a Técnico 4
INSERT INTO asignacion_incidencias (id_incidencia, id_tecnico) VALUES (4, 4);
-- Incidencia 5 a Técnico 2
INSERT INTO asignacion_incidencias (id_incidencia, id_tecnico) VALUES (5, 2);
-- Incidencia 6 a Técnico 3
INSERT INTO asignacion_incidencias (id_incidencia, id_tecnico) VALUES (6, 3);
-- Incidencia 9 a Técnico 4
INSERT INTO asignacion_incidencias (id_incidencia, id_tecnico) VALUES (9, 4);

-- Logs de ejemplo para el bot
INSERT INTO whatsapp_logs (incidencias_id, telefono_destino, mensaje, estado_envio, fecha_envio) VALUES 
(1, '611223344', 'Hola Luis, tu incidencia INC-001 está en curso.', 'exito', NOW()),
(3, '600000007', 'Hola Pepe, hemos asignado a un técnico para tu avería INC-003.', 'exito', NOW());

COMMIT;