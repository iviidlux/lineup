-- =====================================================
-- DATOS DE PRUEBA PARA LINEUP
-- =====================================================
USE lineup_db;

-- =====================================================
-- INSERTAR USUARIOS (admin, barbero, cliente)
-- =====================================================
-- Password para todos: demo123 (sin encriptar para desarrollo)

-- Super Admin
INSERT INTO usuarios (nombre, apellido, email, password_hash, telefono, tipo_usuario) VALUES
('Admin', 'Sistema', 'admin@lineup.test', 'demo123', '+52 999 000 0000', 'admin');

-- Barberos
INSERT INTO usuarios (nombre, apellido, email, password_hash, telefono, tipo_usuario) VALUES
('Juan', 'Pérez', 'juan@lineup.test', 'demo123', '+52 999 111 2222', 'barbero'),
('Carlos', 'Gómez', 'carlos@lineup.test', 'demo123', '+52 999 222 3333', 'barbero'),
('Luis', 'Martínez', 'luis@lineup.test', 'demo123', '+52 999 333 4444', 'barbero');

-- Clientes
INSERT INTO usuarios (nombre, apellido, email, password_hash, telefono, tipo_usuario) VALUES
('Marco', 'López', 'marco@lineup.test', 'demo123', '+52 999 555 6666', 'cliente'),
('Ana', 'García', 'ana@lineup.test', 'demo123', '+52 999 666 7777', 'cliente'),
('Pedro', 'Ramírez', 'pedro@lineup.test', 'demo123', '+52 999 777 8888', 'cliente');

-- =====================================================
-- INSERTAR BARBERÍAS
-- =====================================================
INSERT INTO barberias (nombre, telefono, email, direccion, ciudad, estado, codigo_postal, imagen, descripcion, estado_barberia, horario_apertura, horario_cierre, dias_laborales, capacidad_maxima) VALUES
('LineUp Centro', '+52 993 123 4567', 'centro@lineup.mx', 'Av. 27 de Febrero #123, Col. Centro', 'Villahermosa', 'Tabasco', '86000', 'barberia-centro.png', 'Barbería en el corazón de Villahermosa con servicio profesional', 'activa', '09:00:00', '20:00:00', 'lunes,martes,miercoles,jueves,viernes,sabado', 5),
('LineUp Reforma', '+52 993 765 4321', 'reforma@lineup.mx', 'Av. Paseo Tabasco #456, Col. Tabasco 2000', 'Villahermosa', 'Tabasco', '86035', 'barberia-tab2000.png', 'Barbería premium en Tabasco 2000 con ambiente moderno', 'activa', '10:00:00', '21:00:00', 'lunes,martes,miercoles,jueves,viernes,sabado,domingo', 8),
('LineUp Plaza', '+52 993 888 9999', 'plaza@lineup.mx', 'Blvd. Adolfo Ruiz Cortines #789', 'Villahermosa', 'Tabasco', '86100', 'barberia-casablanca.png', 'Tu barbería de confianza con los mejores barberos', 'activa', '09:00:00', '19:00:00', 'martes,miercoles,jueves,viernes,sabado', 4);

-- =====================================================
-- INSERTAR BARBEROS (vinculados a usuarios y barberías)
-- =====================================================
INSERT INTO barberos (id_usuario, id_barberia, especialidades, anos_experiencia, estatus, horario_inicio, horario_fin, fecha_contratacion) VALUES
((SELECT id_usuario FROM usuarios WHERE email = 'juan@lineup.test'), 1, 'Fade, Corte clásico, Arreglo de barba', 5, 'activo', '09:00:00', '17:00:00', '2023-01-15'),
((SELECT id_usuario FROM usuarios WHERE email = 'carlos@lineup.test'), 2, 'Corte moderno, Diseños, Tinte', 3, 'activo', '10:00:00', '18:00:00', '2023-06-01'),
((SELECT id_usuario FROM usuarios WHERE email = 'luis@lineup.test'), 1, 'Corte clásico, Barba, Tratamientos', 7, 'activo', '13:00:00', '21:00:00', '2022-03-10');

-- =====================================================
-- INSERTAR CLIENTES (vinculados a usuarios)
-- =====================================================
INSERT INTO clientes (id_usuario, tipo_cabello, total_visitas, cliente_frecuente, estado_cliente) VALUES
((SELECT id_usuario FROM usuarios WHERE email = 'marco@lineup.test'), 'Lacio', 12, TRUE, 'activo'),
((SELECT id_usuario FROM usuarios WHERE email = 'ana@lineup.test'), 'Ondulado', 5, FALSE, 'activo'),
((SELECT id_usuario FROM usuarios WHERE email = 'pedro@lineup.test'), 'Rizado', 8, TRUE, 'activo');

-- =====================================================
-- INSERTAR SERVICIOS
-- =====================================================
INSERT INTO servicios (nombre, descripcion, duracion_minutos, precio_base, categoria) VALUES
('Corte clásico', 'Corte tradicional con tijera y máquina', 30, 120.00, 'corte'),
('Fade', 'Degradado profesional con diferentes estilos', 40, 150.00, 'corte'),
('Arreglo de barba', 'Recorte y perfilado de barba', 20, 100.00, 'barba'),
('Corte moderno', 'Estilos actuales y tendencias', 45, 180.00, 'corte'),
('Tinte', 'Aplicación de tinte de color', 60, 300.00, 'tinte'),
('Diseños', 'Diseños personalizados en cabello', 30, 150.00, 'diseno'),
('Tratamiento capilar', 'Tratamiento hidratante para cabello', 50, 250.00, 'tratamiento'),
('Afeitado clásico', 'Afeitado con navaja y toallas calientes', 30, 180.00, 'barba');

-- =====================================================
-- ASIGNAR SERVICIOS A BARBERÍAS
-- =====================================================
-- LineUp Centro ofrece todos los servicios básicos
INSERT INTO servicios_barberia (id_servicio, id_barberia, precio_especifico) VALUES
(1, 1, 120.00),
(2, 1, 150.00),
(3, 1, 100.00),
(7, 1, 250.00),
(8, 1, 180.00);

-- LineUp Reforma ofrece servicios premium
INSERT INTO servicios_barberia (id_servicio, id_barberia, precio_especifico) VALUES
(1, 2, 140.00),
(2, 2, 170.00),
(3, 2, 120.00),
(4, 2, 200.00),
(5, 2, 350.00),
(6, 2, 180.00),
(7, 2, 280.00);

-- LineUp Plaza servicios intermedios
INSERT INTO servicios_barberia (id_servicio, id_barberia, precio_especifico) VALUES
(1, 3, 130.00),
(2, 3, 160.00),
(3, 3, 110.00),
(4, 3, 190.00);

-- =====================================================
-- INSERTAR CITAS DE EJEMPLO
-- =====================================================
INSERT INTO citas (id_cliente, id_barbero, id_barberia, id_servicio, fecha_cita, hora_inicio, hora_fin, estatus, precio_final) VALUES
-- Citas confirmadas
(1, 1, 1, 2, '2025-11-10', '10:00:00', '10:40:00', 'confirmada', 150.00),
(2, 2, 2, 4, '2025-11-10', '14:00:00', '14:45:00', 'confirmada', 200.00),
(3, 1, 1, 1, '2025-11-11', '11:00:00', '11:30:00', 'confirmada', 120.00),
-- Citas completadas (historial)
(1, 1, 1, 2, '2025-10-15', '10:00:00', '10:40:00', 'completada', 150.00),
(2, 3, 1, 3, '2025-10-20', '15:00:00', '15:20:00', 'completada', 100.00),
(3, 2, 2, 5, '2025-10-25', '16:00:00', '17:00:00', 'completada', 350.00);

-- =====================================================
-- INSERTAR PAGOS DE CITAS COMPLETADAS
-- =====================================================
INSERT INTO pagos (id_cita, monto, metodo_pago, estatus_pago, fecha_pago) VALUES
(4, 150.00, 'efectivo', 'pagado', '2025-10-15 10:45:00'),
(5, 100.00, 'tarjeta', 'pagado', '2025-10-20 15:25:00'),
(6, 350.00, 'transferencia', 'pagado', '2025-10-25 17:10:00');

-- =====================================================
-- INSERTAR CALIFICACIONES
-- =====================================================
INSERT INTO calificaciones (id_cita, id_cliente, id_barbero, calificacion, comentario) VALUES
(4, 1, 1, 5, 'Excelente servicio, muy profesional y atento'),
(5, 2, 3, 4, 'Buen trabajo, aunque esperé un poco'),
(6, 3, 2, 5, 'Increíble resultado, totalmente recomendado');

-- =====================================================
-- RESUMEN DE CREDENCIALES DE PRUEBA
-- =====================================================
-- Todos los usuarios tienen la contraseña: demo123
-- 
-- ADMINISTRADOR:
--   Email: admin@lineup.test
--   Tipo: admin
--
-- BARBEROS:
--   Email: juan@lineup.test (LineUp Centro)
--   Email: carlos@lineup.test (LineUp Reforma)
--   Email: luis@lineup.test (LineUp Centro)
--   Tipo: barbero
--
-- CLIENTES:
--   Email: marco@lineup.test
--   Email: ana@lineup.test
--   Email: pedro@lineup.test
--   Tipo: cliente
