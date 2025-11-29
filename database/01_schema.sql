-- =====================================================
-- BASE DE DATOS LINEUP - SISTEMA DE GESTIÓN DE BARBERÍAS
-- =====================================================

-- Crear base de datos
DROP DATABASE IF EXISTS lineup_db;
CREATE DATABASE lineup_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lineup_db;

-- =====================================================
-- TABLA: usuarios
-- Almacena todos los usuarios del sistema (administradores, barberos, clientes)
-- =====================================================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    tipo_usuario ENUM('admin', 'barbero', 'cliente') NOT NULL DEFAULT 'cliente',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso DATETIME,
    activo BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_tipo_usuario (tipo_usuario)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: barberias
-- Información de las barberías registradas en el sistema
-- =====================================================
CREATE TABLE barberias (
    id_barberia INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(150),
    direccion TEXT,
    ciudad VARCHAR(100),
    estado VARCHAR(100),
    codigo_postal VARCHAR(10),
    imagen VARCHAR(255),
    descripcion TEXT,
    estado_barberia ENUM('activa', 'inactiva', 'proxima_apertura', 'en_remodelacion') DEFAULT 'activa',
    horario_apertura TIME,
    horario_cierre TIME,
    dias_laborales SET('lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'),
    capacidad_maxima INT DEFAULT 1,
    notas TEXT,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ciudad (ciudad),
    INDEX idx_estado_barberia (estado_barberia)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: barberos
-- Información de los barberos que trabajan en las barberías
-- =====================================================
CREATE TABLE barberos (
    id_barbero INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_barberia INT NOT NULL,
    especialidades TEXT,
    anos_experiencia INT DEFAULT 0,
    estatus ENUM('activo', 'inactivo', 'en_capacitacion', 'vacaciones') DEFAULT 'activo',
    calificacion_promedio DECIMAL(3,2) DEFAULT 0.00,
    total_servicios INT DEFAULT 0,
    horario_inicio TIME,
    horario_fin TIME,
    notas TEXT,
    fecha_contratacion DATE,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_barberia) REFERENCES barberias(id_barberia) ON DELETE CASCADE,
    INDEX idx_barberia (id_barberia),
    INDEX idx_estatus (estatus)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: clientes
-- Información adicional específica de los clientes
-- =====================================================
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    preferencias TEXT,
    tipo_cabello VARCHAR(50),
    alergias TEXT,
    notas TEXT,
    fecha_ultima_visita DATE,
    total_visitas INT DEFAULT 0,
    cliente_frecuente BOOLEAN DEFAULT FALSE,
    estado_cliente ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    INDEX idx_usuario (id_usuario)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: servicios
-- Catálogo de servicios ofrecidos
-- =====================================================
CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    duracion_minutos INT NOT NULL DEFAULT 30,
    precio_base DECIMAL(10,2) NOT NULL,
    categoria ENUM('corte', 'barba', 'tinte', 'tratamiento', 'diseno', 'otros') DEFAULT 'corte',
    activo BOOLEAN DEFAULT TRUE,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_categoria (categoria),
    INDEX idx_activo (activo)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: servicios_barberia
-- Relación entre servicios y barberías con precios específicos
-- =====================================================
CREATE TABLE servicios_barberia (
    id_servicio_barberia INT AUTO_INCREMENT PRIMARY KEY,
    id_servicio INT NOT NULL,
    id_barberia INT NOT NULL,
    precio_especifico DECIMAL(10,2),
    disponible BOOLEAN DEFAULT TRUE,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE CASCADE,
    FOREIGN KEY (id_barberia) REFERENCES barberias(id_barberia) ON DELETE CASCADE,
    UNIQUE KEY unique_servicio_barberia (id_servicio, id_barberia),
    INDEX idx_barberia (id_barberia)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: citas
-- Registro de todas las citas agendadas
-- =====================================================
CREATE TABLE citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_barbero INT NOT NULL,
    id_barberia INT NOT NULL,
    id_servicio INT NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    estatus ENUM('pendiente', 'confirmada', 'en_proceso', 'completada', 'cancelada', 'no_asistio') DEFAULT 'pendiente',
    precio_final DECIMAL(10,2),
    notas TEXT,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE,
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero) ON DELETE CASCADE,
    FOREIGN KEY (id_barberia) REFERENCES barberias(id_barberia) ON DELETE CASCADE,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE CASCADE,
    INDEX idx_fecha_cita (fecha_cita),
    INDEX idx_barbero (id_barbero),
    INDEX idx_barberia (id_barberia),
    INDEX idx_estatus (estatus),
    INDEX idx_cliente (id_cliente)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: pagos
-- Registro de pagos realizados por las citas
-- =====================================================
CREATE TABLE pagos (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_cita INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    metodo_pago ENUM('efectivo', 'tarjeta', 'transferencia', 'otro') DEFAULT 'efectivo',
    estatus_pago ENUM('pendiente', 'pagado', 'reembolsado') DEFAULT 'pendiente',
    fecha_pago DATETIME DEFAULT CURRENT_TIMESTAMP,
    notas TEXT,
    FOREIGN KEY (id_cita) REFERENCES citas(id_cita) ON DELETE CASCADE,
    INDEX idx_cita (id_cita),
    INDEX idx_fecha_pago (fecha_pago)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: calificaciones
-- Calificaciones y reseñas de los clientes
-- =====================================================
CREATE TABLE calificaciones (
    id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_cita INT NOT NULL,
    id_cliente INT NOT NULL,
    id_barbero INT NOT NULL,
    calificacion INT NOT NULL CHECK (calificacion BETWEEN 1 AND 5),
    comentario TEXT,
    fecha_calificacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cita) REFERENCES citas(id_cita) ON DELETE CASCADE,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE,
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero) ON DELETE CASCADE,
    INDEX idx_barbero (id_barbero),
    INDEX idx_calificacion (calificacion)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: horarios_barbero
-- Horarios específicos de disponibilidad de barberos
-- =====================================================
CREATE TABLE horarios_barbero (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    id_barbero INT NOT NULL,
    dia_semana ENUM('lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo') NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero) ON DELETE CASCADE,
    INDEX idx_barbero_dia (id_barbero, dia_semana)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: dias_no_laborables
-- Registro de días festivos o no laborables por barbería
-- =====================================================
CREATE TABLE dias_no_laborables (
    id_dia_no_laborable INT AUTO_INCREMENT PRIMARY KEY,
    id_barberia INT NOT NULL,
    fecha DATE NOT NULL,
    motivo VARCHAR(200),
    FOREIGN KEY (id_barberia) REFERENCES barberias(id_barberia) ON DELETE CASCADE,
    INDEX idx_barberia_fecha (id_barberia, fecha)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: notificaciones
-- Sistema de notificaciones para usuarios
-- =====================================================
CREATE TABLE notificaciones (
    id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    tipo_notificacion ENUM('cita', 'recordatorio', 'promocion', 'sistema') DEFAULT 'sistema',
    titulo VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    leida BOOLEAN DEFAULT FALSE,
    fecha_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    INDEX idx_usuario_leida (id_usuario, leida)
) ENGINE=InnoDB;


-- =====================================================
-- VISTAS ÚTILES
-- =====================================================

-- Vista de citas con información completa
CREATE VIEW vista_citas_completas AS
SELECT 
    c.id_cita,
    c.fecha_cita,
    c.hora_inicio,
    c.hora_fin,
    c.estatus,
    c.precio_final,
    CONCAT(uc.nombre, ' ', uc.apellido) AS nombre_cliente,
    uc.telefono AS telefono_cliente,
    CONCAT(ub.nombre, ' ', ub.apellido) AS nombre_barbero,
    bar.nombre AS nombre_barberia,
    s.nombre AS nombre_servicio,
    s.duracion_minutos
FROM citas c
INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
INNER JOIN usuarios uc ON cl.id_usuario = uc.id_usuario
INNER JOIN barberos ba ON c.id_barbero = ba.id_barbero
INNER JOIN usuarios ub ON ba.id_usuario = ub.id_usuario
INNER JOIN barberias bar ON c.id_barberia = bar.id_barberia
INNER JOIN servicios s ON c.id_servicio = s.id_servicio;

-- Vista de estadísticas por barbero
CREATE VIEW vista_estadisticas_barberos AS
SELECT 
    b.id_barbero,
    CONCAT(u.nombre, ' ', u.apellido) AS nombre_barbero,
    bar.nombre AS nombre_barberia,
    b.especialidades,
    b.calificacion_promedio,
    COUNT(DISTINCT c.id_cita) AS total_citas,
    COUNT(DISTINCT CASE WHEN c.estatus = 'completada' THEN c.id_cita END) AS citas_completadas,
    COUNT(DISTINCT cal.id_calificacion) AS total_calificaciones
FROM barberos b
INNER JOIN usuarios u ON b.id_usuario = u.id_usuario
INNER JOIN barberias bar ON b.id_barberia = bar.id_barberia
LEFT JOIN citas c ON b.id_barbero = c.id_barbero
LEFT JOIN calificaciones cal ON b.id_barbero = cal.id_barbero
GROUP BY b.id_barbero, u.nombre, u.apellido, bar.nombre, b.especialidades, b.calificacion_promedio;

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS
-- =====================================================

DELIMITER //

-- Procedimiento para registrar una nueva cita
CREATE PROCEDURE sp_registrar_cita(
    IN p_id_cliente INT,
    IN p_id_barbero INT,
    IN p_id_barberia INT,
    IN p_id_servicio INT,
    IN p_fecha_cita DATE,
    IN p_hora_inicio TIME,
    IN p_notas TEXT
)
BEGIN
    DECLARE v_duracion INT;
    DECLARE v_hora_fin TIME;
    DECLARE v_precio DECIMAL(10,2);
    
    -- Obtener duración del servicio
    SELECT duracion_minutos INTO v_duracion FROM servicios WHERE id_servicio = p_id_servicio;
    
    -- Calcular hora de fin
    SET v_hora_fin = ADDTIME(p_hora_inicio, SEC_TO_TIME(v_duracion * 60));
    
    -- Obtener precio del servicio
    SELECT COALESCE(precio_especifico, precio_base) INTO v_precio
    FROM servicios_barberia sb
    INNER JOIN servicios s ON sb.id_servicio = s.id_servicio
    WHERE sb.id_servicio = p_id_servicio AND sb.id_barberia = p_id_barberia;
    
    -- Insertar la cita
    INSERT INTO citas (id_cliente, id_barbero, id_barberia, id_servicio, fecha_cita, hora_inicio, hora_fin, precio_final, notas)
    VALUES (p_id_cliente, p_id_barbero, p_id_barberia, p_id_servicio, p_fecha_cita, p_hora_inicio, v_hora_fin, v_precio, p_notas);
END //

-- Procedimiento para actualizar estadísticas del barbero
CREATE PROCEDURE sp_actualizar_estadisticas_barbero(IN p_id_barbero INT)
BEGIN
    UPDATE barberos
    SET 
        total_servicios = (SELECT COUNT(*) FROM citas WHERE id_barbero = p_id_barbero AND estatus = 'completada'),
        calificacion_promedio = (SELECT COALESCE(AVG(calificacion), 0) FROM calificaciones WHERE id_barbero = p_id_barbero)
    WHERE id_barbero = p_id_barbero;
END //

DELIMITER ;

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================