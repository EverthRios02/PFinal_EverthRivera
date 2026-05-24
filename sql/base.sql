-- ==========================================================
-- GESTIÓN DE INCIDENCIAS
-- ==========================================================

DROP DATABASE IF EXISTS incidencias;
CREATE DATABASE incidencias;
USE incidencias;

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

-- Incidencias (30) — id AUTO_INCREMENT = orden INSERT (id 1 = INC-001 … id 30 = INC-030)
-- Técnicos: 2=Juan, 3=Pedro, 4=María | Clientes: 5=Centro, 6=Hotel, 7=Pepe
INSERT INTO incidencias (
    codigo_seguimiento, titulo, descripcion, ubicacion,
    estado, prioridad, dificultad, resolucion,
    id_tecnico, usuario_id, nombre_contacto_publico, telefono_contacto_publico,
    fecha_creacion, fecha_actualizacion
) VALUES
-- id 1–12: públicas
('INC-001', 'Fallo de fase en portal', 'Sin luz en zonas comunes del rellano 2.', 'Calle Mayor 15', 'en_curso', 'alta', NULL, NULL, 2, NULL, 'Luis Garcia', '611223344', DATE_SUB(NOW(), INTERVAL 22 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-002', 'Interfono no funciona', 'El timbre 3B no abre la puerta de calle.', 'Av. Libertad 4', 'pendiente', 'media', NULL, NULL, NULL, NULL, 'Ana Lopez', '655443322', DATE_SUB(NOW(), INTERVAL 11 DAY), DATE_SUB(NOW(), INTERVAL 11 DAY)),
('INC-003', 'Cortocircuito cocina', 'Salto diferenciales en cocina industrial.', 'Calle Pez 2 (Restaurante Pepe)', 'en_curso', 'alta', NULL, NULL, 3, 7, NULL, NULL, DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-004', 'Luz emergencia fundida', 'Sustitución 4 luminarias emergencia.', 'Gran Vía 50 (Hotel)', 'finalizada', 'baja', 'baja', '4 luminarias LED emergencia instaladas. Autonomía OK.', 4, 6, NULL, NULL, DATE_SUB(NOW(), INTERVAL 26 DAY), DATE_SUB(NOW(), INTERVAL 23 DAY)),
('INC-005', 'Avería ascensor (eléctrica)', 'Fallo en cuadro de maniobras del ascensor.', 'Calle Mayor 15', 'en_curso', 'alta', NULL, NULL, 2, NULL, 'Luis Garcia', '611223344', DATE_SUB(NOW(), INTERVAL 19 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY)),
('INC-006', 'Revisión trimestral', 'Mantenimiento preventivo cuadros eléctricos.', 'Plaza Central 1', 'finalizada', 'baja', 'media', 'Revisión Q1 completada. Informe entregado a la junta.', 3, 5, NULL, NULL, DATE_SUB(NOW(), INTERVAL 42 DAY), DATE_SUB(NOW(), INTERVAL 38 DAY)),
('INC-007', 'Farola parpadeando', 'Farola entrada parpadea por la noche.', 'Gran Vía 50 (Hotel)', 'pendiente', 'baja', NULL, NULL, NULL, 6, NULL, NULL, DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY)),
('INC-008', 'Enchufe quemado despacho', 'Olor a quemado en toma despacho.', 'Calle Pez 2', 'pendiente', 'media', NULL, NULL, NULL, 7, NULL, NULL, DATE_SUB(NOW(), INTERVAL 13 DAY), DATE_SUB(NOW(), INTERVAL 13 DAY)),
('INC-009', 'Bombillas fundidas pasillo', 'Sustituir 10 LED en pasillo común.', 'Calle Luna 10', 'finalizada', 'baja', 'baja', 'Instaladas 10 bombillas LED. Iluminación uniforme verificada.', 4, NULL, 'Carlos Saez', '677889900', DATE_SUB(NOW(), INTERVAL 20 DAY), DATE_SUB(NOW(), INTERVAL 17 DAY)),
('INC-010', 'Sin luz en garaje', 'Planta -1 a oscuras.', 'Av. Libertad 4', 'pendiente', 'alta', NULL, NULL, NULL, NULL, 'Portería', '600112233', DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY)),
('INC-011', 'Contador comunitario parado', 'Contador general sin lectura desde ayer.', 'Calle Sol 8', 'pendiente', 'alta', NULL, NULL, NULL, NULL, 'Vecino 4ºA', '688990011', DATE_SUB(NOW(), INTERVAL 6 HOUR), DATE_SUB(NOW(), INTERVAL 6 HOUR)),
('INC-012', 'Magnetotérmico salón comunal', 'Disparos recurrentes en línea salón.', 'Plaza Central 1', 'finalizada', 'media', 'media', 'Magnetotérmico 16A sustituido. Prueba de carga sin disparos.', 2, 5, NULL, NULL, DATE_SUB(NOW(), INTERVAL 14 DAY), DATE_SUB(NOW(), INTERVAL 11 DAY)),
-- id 13–20
('INC-013', 'Campana extractora falla', 'Motor campana no arranca tras reforma.', 'Calle Pez 2', 'en_curso', 'alta', NULL, NULL, 2, 7, NULL, NULL, DATE_SUB(NOW(), INTERVAL 11 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-014', 'Iluminación escalera B', 'Mitad de luminarias escalera B apagadas.', 'Plaza Central 1', 'en_curso', 'media', NULL, NULL, 2, 5, NULL, NULL, DATE_SUB(NOW(), INTERVAL 18 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY)),
('INC-015', 'Rittal cuarto telecom', 'Cuadro RITT sin tensión en bajo.', 'Calle Mayor 15', 'finalizada', 'alta', 'alta', 'Fusible de protección sustituido. Tensión estable 48 h.', 3, NULL, 'Admin. fincas', '611223344', DATE_SUB(NOW(), INTERVAL 30 DAY), DATE_SUB(NOW(), INTERVAL 26 DAY)),
('INC-016', 'Habitación 302 sin luz', 'Circuito habitación 302 sin tensión.', 'Gran Vía 50 (Hotel)', 'en_curso', 'alta', NULL, NULL, 4, 6, NULL, NULL, DATE_SUB(NOW(), INTERVAL 6 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-017', 'Cocina industrial parcial', 'Línea hornos pierde fase intermitente.', 'Gran Vía 50 (Hotel)', 'en_curso', 'alta', NULL, NULL, 4, 6, NULL, NULL, DATE_SUB(NOW(), INTERVAL 8 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY)),
('INC-018', 'Farola calle apagada', 'Farola esquina sin encender al anochecer.', 'Calle Travesía 3', 'finalizada', 'media', 'baja', 'Reemplazado fotocélula y cableado perimetral.', 2, NULL, 'Ayuntamiento vecino', '699001122', DATE_SUB(NOW(), INTERVAL 28 DAY), DATE_SUB(NOW(), INTERVAL 24 DAY)),
('INC-019', 'Chispazo en cuadro portal', 'Chispazo audible al conectar lavadora comunitaria.', 'Plaza del Carmen 2', 'en_curso', 'alta', NULL, NULL, 3, NULL, 'Presidente comunidad', '622334455', DATE_SUB(NOW(), INTERVAL 9 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-020', 'Sobretensión cuadro piscina', 'Luz piscina parpadea al arrancar bomba.', 'Plaza Central 1', 'pendiente', 'media', NULL, NULL, 2, 5, NULL, NULL, DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY)),
-- id 21–30
('INC-021', 'Neón fachada apagado', 'Letrero neón fachada sin encender.', 'Calle Pez 2', 'finalizada', 'baja', 'baja', 'Transformador neón sustituido. Horario programador revisado.', 4, 7, NULL, NULL, DATE_SUB(NOW(), INTERVAL 24 DAY), DATE_SUB(NOW(), INTERVAL 21 DAY)),
('INC-022', 'Punto de carga BM falla', 'Punto recarga bici no entrega corriente.', 'Paseo Mar 12', 'en_curso', 'alta', NULL, NULL, 2, NULL, 'Conserje', '633445566', DATE_SUB(NOW(), INTERVAL 16 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY)),
('INC-023', 'Congelador cámara sin frío', 'Línea dedicada conexión congelador intermitente.', 'Calle Pez 2', 'en_curso', 'media', NULL, NULL, 3, 7, NULL, NULL, DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-024', 'Sala conferencias a oscuras', 'Cuadro sala B sin alimentación.', 'Gran Vía 50 (Hotel)', 'finalizada', 'alta', 'media', 'Bornes sueltos en regleta. Reapriete y verificación OK.', 4, 6, NULL, NULL, DATE_SUB(NOW(), INTERVAL 12 DAY), DATE_SUB(NOW(), INTERVAL 9 DAY)),
('INC-025', 'Timbre portal sin sonido', 'Ramo timbre general interrumpido.', 'Calle Roble 7', 'pendiente', 'baja', NULL, NULL, NULL, NULL, 'María Portera', '644556677', DATE_SUB(NOW(), INTERVAL 9 DAY), DATE_SUB(NOW(), INTERVAL 9 DAY)),
('INC-026', 'Humedad en cuadro garaje', 'Humedad en derivación garaje planta -2.', 'Av. Libertad 4', 'en_curso', 'media', NULL, NULL, 4, NULL, 'Garaje', '600112233', DATE_SUB(NOW(), INTERVAL 7 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-027', 'Diferencial piscina salta', 'Diferencial 30 mA salta al encender climatización.', 'Plaza Central 1', 'finalizada', 'alta', 'alta', 'Fuga a tierra en resistencia. Elemento reemplazado.', 3, 5, NULL, NULL, DATE_SUB(NOW(), INTERVAL 21 DAY), DATE_SUB(NOW(), INTERVAL 18 DAY)),
('INC-028', 'Parking sin detección', 'Sensores movimiento parking no activan luces.', 'Gran Vía 50 (Hotel)', 'pendiente', 'alta', NULL, NULL, NULL, 6, NULL, NULL, DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY)),
('INC-029', 'Terraza sin enchufes', 'Tomas terraza sin tensión tras lluvia.', 'Calle Pez 2', 'en_curso', 'baja', NULL, NULL, 4, 7, NULL, NULL, DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('INC-030', 'Avería máquina café', 'Toma dedicada máquina dispara diferencial.', 'Calle Pez 2', 'finalizada', 'media', 'baja', 'Cable dañado por humedad sustituido. Diferencial verificado.', 3, 7, NULL, NULL, DATE_SUB(NOW(), INTERVAL 16 DAY), DATE_SUB(NOW(), INTERVAL 13 DAY));

-- ============================================================
-- ASIGNACIONES (id_incidencia = mismo número que INC-XXX)
-- ============================================================
INSERT INTO asignacion_incidencias (id_incidencia, id_tecnico, fecha_asignacion, activo) VALUES
(1,  2, DATE_SUB(NOW(), INTERVAL 21 DAY), 1),
(3,  3, DATE_SUB(NOW(), INTERVAL 9 DAY),  1),
(4,  4, DATE_SUB(NOW(), INTERVAL 25 DAY), 1),
(5,  2, DATE_SUB(NOW(), INTERVAL 18 DAY), 1),
(6,  3, DATE_SUB(NOW(), INTERVAL 41 DAY), 1),
(9,  4, DATE_SUB(NOW(), INTERVAL 19 DAY), 1),
(12, 2, DATE_SUB(NOW(), INTERVAL 13 DAY), 1),
(13, 3, DATE_SUB(NOW(), INTERVAL 10 DAY), 0),
(13, 2, DATE_SUB(NOW(), INTERVAL 8 DAY),  1),
(14, 2, DATE_SUB(NOW(), INTERVAL 17 DAY), 1),
(15, 3, DATE_SUB(NOW(), INTERVAL 29 DAY), 1),
(16, 4, DATE_SUB(NOW(), INTERVAL 5 DAY),  1),
(17, 4, DATE_SUB(NOW(), INTERVAL 7 DAY),  1),
(18, 2, DATE_SUB(NOW(), INTERVAL 27 DAY), 1),
(19, 3, DATE_SUB(NOW(), INTERVAL 8 DAY),  1),
(20, 2, DATE_SUB(NOW(), INTERVAL 3 DAY),  1),
(21, 4, DATE_SUB(NOW(), INTERVAL 23 DAY), 1),
(22, 2, DATE_SUB(NOW(), INTERVAL 15 DAY), 1),
(23, 3, DATE_SUB(NOW(), INTERVAL 4 DAY),  1),
(24, 4, DATE_SUB(NOW(), INTERVAL 11 DAY), 1),
(26, 4, DATE_SUB(NOW(), INTERVAL 6 DAY),  1),
(27, 3, DATE_SUB(NOW(), INTERVAL 20 DAY), 1),
(29, 4, DATE_SUB(NOW(), INTERVAL 3 DAY),  1),
(30, 3, DATE_SUB(NOW(), INTERVAL 15 DAY), 1);
-- ============================================================
-- HISTORIAL (línea de tiempo + cierres para estadísticas)
-- id_usuario: 1=admin, 2=Juan, 3=Pedro, 4=María
-- ============================================================
INSERT INTO historial_incidencias (id_incidencia, id_usuario, id_tecnico_asignado, estado_anterior, estado_nuevo, nota_tecnica, resolucion_informe, fecha) VALUES
-- Finalizadas (cierre con resolucion_informe)
(4,  1, 4, 'pendiente', 'en_curso', 'Asignada a María.', NULL, DATE_SUB(NOW(), INTERVAL 25 DAY)),
(4,  4, 4, 'en_curso', 'finalizada', NULL, '4 luminarias LED emergencia instaladas. Autonomía OK.', DATE_SUB(NOW(), INTERVAL 23 DAY)),
(6,  1, 3, 'pendiente', 'en_curso', 'Mantenimiento programado.', NULL, DATE_SUB(NOW(), INTERVAL 40 DAY)),
(6,  3, 3, 'en_curso', 'finalizada', NULL, 'Revisión Q1 completada. Informe entregado a la junta.', DATE_SUB(NOW(), INTERVAL 38 DAY)),
(9,  1, 4, 'pendiente', 'en_curso', 'Material LED en furgoneta.', NULL, DATE_SUB(NOW(), INTERVAL 18 DAY)),
(9,  4, 4, 'en_curso', 'finalizada', NULL, 'Instaladas 10 bombillas LED. Iluminación uniforme verificada.', DATE_SUB(NOW(), INTERVAL 17 DAY)),
(12, 1, 2, 'pendiente', 'en_curso', 'Salón comunal.', NULL, DATE_SUB(NOW(), INTERVAL 13 DAY)),
(12, 2, 2, 'en_curso', 'finalizada', NULL, 'Magnetotérmico 16A sustituido. Prueba de carga sin disparos.', DATE_SUB(NOW(), INTERVAL 11 DAY)),
(15, 1, 3, 'pendiente', 'en_curso', 'Urgente cuarto telecom.', NULL, DATE_SUB(NOW(), INTERVAL 28 DAY)),
(15, 3, 3, 'en_curso', 'finalizada', NULL, 'Fusible de protección sustituido. Tensión estable 48 h.', DATE_SUB(NOW(), INTERVAL 26 DAY)),
(18, 1, 2, 'pendiente', 'en_curso', NULL, NULL, DATE_SUB(NOW(), INTERVAL 26 DAY)),
(18, 2, 2, 'en_curso', 'finalizada', NULL, 'Reemplazado fotocélula y cableado perimetral.', DATE_SUB(NOW(), INTERVAL 24 DAY)),
(21, 1, 4, 'pendiente', 'en_curso', NULL, NULL, DATE_SUB(NOW(), INTERVAL 22 DAY)),
(21, 4, 4, 'en_curso', 'finalizada', NULL, 'Transformador neón sustituido. Horario programador revisado.', DATE_SUB(NOW(), INTERVAL 21 DAY)),
(24, 1, 4, 'pendiente', 'en_curso', 'Sala conferencias.', NULL, DATE_SUB(NOW(), INTERVAL 11 DAY)),
(24, 4, 4, 'en_curso', 'finalizada', NULL, 'Bornes sueltos en regleta. Reapriete y verificación OK.', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(27, 1, 3, 'pendiente', 'en_curso', 'Piscina climatización.', NULL, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(27, 3, 3, 'en_curso', 'finalizada', NULL, 'Fuga a tierra en resistencia. Elemento reemplazado.', DATE_SUB(NOW(), INTERVAL 18 DAY)),
(30, 1, 3, 'pendiente', 'en_curso', NULL, NULL, DATE_SUB(NOW(), INTERVAL 15 DAY)),
(30, 3, 3, 'en_curso', 'finalizada', NULL, 'Cable dañado por humedad sustituido. Diferencial verificado.', DATE_SUB(NOW(), INTERVAL 13 DAY)),
-- En curso con notas (modal gestión / demo admin)
(1,  1, 2, 'pendiente', 'en_curso', 'Urgente: falta fase L2 en cuadro general.', NULL, DATE_SUB(NOW(), INTERVAL 21 DAY)),
(1,  2, 2, 'en_curso', 'en_curso', 'Repuesto pedido. Visita programada.', NULL, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3,  1, 3, 'pendiente', 'en_curso', 'Cocina industrial: posible derivación.', NULL, DATE_SUB(NOW(), INTERVAL 9 DAY)),
(3,  3, 3, 'en_curso', 'en_curso', 'Cableado detrás freidora dañado.', NULL, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5,  1, 2, 'pendiente', 'en_curso', 'Coordinado con mantenimiento ascensor.', NULL, DATE_SUB(NOW(), INTERVAL 17 DAY)),
(13, 1, 3, 'pendiente', 'en_curso', 'Primera visita Pedro.', NULL, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(13, 1, 2, 'en_curso', 'en_curso', 'Reasignada a Juan por carga de Pedro.', NULL, DATE_SUB(NOW(), INTERVAL 8 DAY)),
(13, 2, 2, 'en_curso', 'en_curso', 'Motor campana: condensador en pedido.', NULL, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(14, 1, 2, 'pendiente', 'en_curso', 'Escalera B.', NULL, DATE_SUB(NOW(), INTERVAL 16 DAY)),
(16, 1, 4, 'pendiente', 'en_curso', 'Habitación 302.', NULL, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(19, 1, 3, 'pendiente', 'en_curso', 'Chispazo cuadro portal.', NULL, DATE_SUB(NOW(), INTERVAL 8 DAY)),
(22, 1, 2, 'pendiente', 'en_curso', 'Punto carga bici.', NULL, DATE_SUB(NOW(), INTERVAL 14 DAY)),
-- Cliente: solo cambios de estado visibles en su historial
(7,  1, NULL, 'pendiente', 'pendiente', 'Registrada por hotel. Pendiente asignar.', NULL, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(8,  1, NULL, 'pendiente', 'pendiente', 'Cliente Pepe. Pendiente asignar.', NULL, DATE_SUB(NOW(), INTERVAL 13 DAY));
-- ============================================================
-- WHATSAPP_LOGS — orden cronológico (como la app: crear_publica = cliente + grupo;
-- actualizar_gestion con notificar = cliente). El bot procesa por id ASC.
-- ============================================================
INSERT INTO whatsapp_logs (incidencias_id, telefono_destino, mensaje, destino, estado_envio, fecha_envio) VALUES
-- INC-006 (42 d) — aviso desde cliente fijo: cliente y luego grupo
(6,  '600000005', 'Hola Comunidad Centro, hemos recibido tu aviso sobre *Revisión trimestral*. Tu codigo para seguimiento es: *INC-006*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 42 DAY)),
(6,  '600000005', '🚨 *NUEVA INCIDENCIA: INC-006*\n📍 *Ubicación:* Plaza Central 1\n🔧 *Título:* Revisión trimestral\n📝 *Desc:* Mantenimiento preventivo cuadros eléctricos.\n👤 *Contacto:* Comunidad Centro / (600000005)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 42 DAY), INTERVAL 2 MINUTE)),
-- INC-015 (30 d) — aviso público
(15, '611223344', 'Hola Admin. fincas, hemos recibido tu aviso sobre *Rittal cuarto telecom*. Tu codigo para seguimiento es: *INC-015*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(15, '611223344', '🚨 *NUEVA INCIDENCIA: INC-015*\n📍 *Ubicación:* Calle Mayor 15\n🔧 *Título:* Rittal cuarto telecom\n📝 *Desc:* Cuadro RITT sin tensión en bajo.\n👤 *Contacto:* Admin. fincas / (611223344)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 30 DAY), INTERVAL 2 MINUTE)),
-- INC-018 (28 d)
(18, '699001122', 'Hola Ayuntamiento vecino, hemos recibido tu aviso sobre *Farola calle apagada*. Tu codigo para seguimiento es: *INC-018*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 28 DAY)),
(18, '699001122', '🚨 *NUEVA INCIDENCIA: INC-018*\n📍 *Ubicación:* Calle Travesía 3\n🔧 *Título:* Farola calle apagada\n📝 *Desc:* Farola esquina sin encender al anochecer.\n👤 *Contacto:* Ayuntamiento vecino / (699001122)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 28 DAY), INTERVAL 2 MINUTE)),
-- INC-015 (26 d) — gestión: cambio a finalizada
(15, '611223344', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-015* ha pasado al estado: *Finalizada*.\n\nGracias por su colaboración.', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 26 DAY)),
-- INC-004 (26 d) — aviso hotel (solo grupo: sin teléfono público en ficha)
(4,  'grupo', '🚨 *NUEVA INCIDENCIA: INC-004*\n📍 *Ubicación:* Gran Vía 50 (Hotel)\n🔧 *Título:* Luz emergencia fundida\n📝 *Desc:* Sustitución 4 luminarias emergencia.', 'grupo', 'exito', DATE_SUB(NOW(), INTERVAL 26 DAY)),
-- INC-018 (24 d) — gestión: finalizada
(18, '699001122', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-018* ha pasado al estado: *Finalizada*.\n\nGracias por su colaboración.', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 24 DAY)),
-- INC-004 (23 d) — gestión: finalizada (teléfono del contacto del hotel en demo)
(4,  '600000006', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-004* ha pasado al estado: *Finalizada*.\n\nGracias por su colaboración.', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 23 DAY)),
-- INC-001 (22 d) — aviso público
(1,  '611223344', 'Hola Luis Garcia, hemos recibido tu aviso sobre *Fallo de fase en portal*. Tu codigo para seguimiento es: *INC-001*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 22 DAY)),
(1,  '611223344', '🚨 *NUEVA INCIDENCIA: INC-001*\n📍 *Ubicación:* Calle Mayor 15\n🔧 *Título:* Fallo de fase en portal\n📝 *Desc:* Sin luz en zonas comunes del rellano 2.\n👤 *Contacto:* Luis Garcia / (611223344)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 22 DAY), INTERVAL 2 MINUTE)),
-- INC-001 (21 d) — gestión: en_curso
(1,  '611223344', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-001* ha pasado al estado: *En curso*.\n\nGracias por su colaboración.', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 21 DAY)),
-- INC-009 (20 d)
(9,  '677889900', 'Hola Carlos Saez, hemos recibido tu aviso sobre *Bombillas fundidas pasillo*. Tu codigo para seguimiento es: *INC-009*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 20 DAY)),
(9,  '677889900', '🚨 *NUEVA INCIDENCIA: INC-009*\n📍 *Ubicación:* Calle Luna 10\n🔧 *Título:* Bombillas fundidas pasillo\n📝 *Desc:* Sustituir 10 LED en pasillo común.\n👤 *Contacto:* Carlos Saez / (677889900)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 20 DAY), INTERVAL 2 MINUTE)),
-- INC-009 (17 d) — gestión: finalizada
(9,  '677889900', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-009* ha pasado al estado: *Finalizada*.\n\nGracias por su colaboración.', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 17 DAY)),
-- INC-022 (16 d) — aviso público
(22, '633445566', 'Hola Conserje, hemos recibido tu aviso sobre *Punto de carga BM falla*. Tu codigo para seguimiento es: *INC-022*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 16 DAY)),
(22, '633445566', '🚨 *NUEVA INCIDENCIA: INC-022*\n📍 *Ubicación:* Paseo Mar 12\n🔧 *Título:* Punto de carga BM falla\n📝 *Desc:* Punto recarga bici no entrega corriente.\n👤 *Contacto:* Conserje / (633445566)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 16 DAY), INTERVAL 2 MINUTE)),
-- INC-012 (14 d) — gestión: finalizada (cliente fijo)
(12, '600000005', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-012* ha pasado al estado: *Finalizada*.\n\nGracias por su colaboración.', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 14 DAY)),
-- INC-002 (11 d) — aviso público
(2,  '655443322', 'Hola Ana Lopez, hemos recibido tu aviso sobre *Interfono no funciona*. Tu codigo para seguimiento es: *INC-002*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 11 DAY)),
(2,  '655443322', '🚨 *NUEVA INCIDENCIA: INC-002*\n📍 *Ubicación:* Av. Libertad 4\n🔧 *Título:* Interfono no funciona\n📝 *Desc:* El timbre 3B no abre la puerta de calle.\n👤 *Contacto:* Ana Lopez / (655443322)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 11 DAY), INTERVAL 2 MINUTE)),
-- INC-002 (5 d) — gestión fallida al notificar (bot/error)
(2,  '655443322', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-002* ha pasado al estado: *Pendiente*.\n\nGracias por su colaboración.', 'cliente', 'error', DATE_SUB(NOW(), INTERVAL 5 DAY)),
-- INC-010 (4 d) — aviso público
(10, '600112233', 'Hola Portería, hemos recibido tu aviso sobre *Sin luz en garaje*. Tu codigo para seguimiento es: *INC-010*', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(10, '600112233', '🚨 *NUEVA INCIDENCIA: INC-010*\n📍 *Ubicación:* Av. Libertad 4\n🔧 *Título:* Sin luz en garaje\n📝 *Desc:* Planta -1 a oscuras.\n👤 *Contacto:* Portería / (600112233)', 'grupo', 'exito', DATE_ADD(DATE_SUB(NOW(), INTERVAL 4 DAY), INTERVAL 2 MINUTE)),
-- INC-022 (3 d) — gestión: en_curso
(22, '633445566', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-022* ha pasado al estado: *En curso*.\n\nGracias por su colaboración.', 'cliente', 'exito', DATE_SUB(NOW(), INTERVAL 3 DAY)),
-- INC-028 (2 d) — aviso hotel (grupo)
(28, 'grupo', '🚨 *NUEVA INCIDENCIA: INC-028*\n📍 *Ubicación:* Gran Vía 50 (Hotel)\n🔧 *Título:* Parking sin detección\n📝 *Desc:* Sensores movimiento parking no activan luces.', 'grupo', 'exito', DATE_SUB(NOW(), INTERVAL 2 DAY)),
-- Cola pendiente (sin fecha_envio; el bot los procesará en este orden de id)
(11, '688990011', 'Hola Vecino 4ºA, hemos recibido tu aviso sobre *Contador comunitario parado*. Tu codigo para seguimiento es: *INC-011*', 'cliente', 'pendiente', NULL),
(11, '688990011', '🚨 *NUEVA INCIDENCIA: INC-011*\n📍 *Ubicación:* Calle Sol 8\n🔧 *Título:* Contador comunitario parado\n📝 *Desc:* Contador general sin lectura desde ayer.\n👤 *Contacto:* Vecino 4ºA / (688990011)', 'grupo', 'pendiente', NULL),
(13, '600000007', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-013* ha pasado al estado: *En curso*.\n\nGracias por su colaboración.', 'cliente', 'pendiente', NULL),
(10, '600112233', '📢 *Actualización de incidencia*\n\nHola, le informamos desde *Gestión Eléctrica* que su aviso *INC-010* ha pasado al estado: *En curso*.\n\nGracias por su colaboración.', 'cliente', 'pendiente', NULL);

COMMIT;