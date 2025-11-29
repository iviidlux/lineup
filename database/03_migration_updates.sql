-- =====================================================
-- MIGRACIÓN: Actualizar estructura existente
-- Ejecutar este script si ya tienes datos en la base de datos
-- =====================================================
USE lineup_db;

-- Agregar campo imagen a barberias si no existe
ALTER TABLE barberias 
ADD COLUMN IF NOT EXISTS imagen VARCHAR(255) AFTER codigo_postal,
ADD COLUMN IF NOT EXISTS descripcion TEXT AFTER imagen;

-- Agregar campo estado_cliente a clientes si no existe
ALTER TABLE clientes 
ADD COLUMN IF NOT EXISTS estado_cliente ENUM('activo', 'inactivo') DEFAULT 'activo' AFTER cliente_frecuente;

-- Actualizar imágenes de barberías existentes
UPDATE barberias SET imagen = 'barberia-centro.png', 
                     descripcion = 'Barbería en el corazón de Villahermosa con servicio profesional'
WHERE nombre = 'LineUp Centro';

UPDATE barberias SET imagen = 'barberia-tab2000.png',
                     descripcion = 'Barbería premium en Tabasco 2000 con ambiente moderno'
WHERE nombre = 'LineUp Reforma';

UPDATE barberias SET imagen = 'barberia-casablanca.png',
                     descripcion = 'Tu barbería de confianza con los mejores barberos'
WHERE nombre = 'LineUp Plaza';

-- Actualizar todos los clientes existentes a estado activo
UPDATE clientes SET estado_cliente = 'activo' WHERE estado_cliente IS NULL;
