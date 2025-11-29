-- =====================================================
-- ACTUALIZAR CONTRASEÑAS A TEXTO PLANO (SOLO DESARROLLO)
-- Este script actualiza todas las contraseñas a "demo123" sin hash
-- ADVERTENCIA: NO usar en producción
-- =====================================================
USE lineup_db;

-- Actualizar todas las contraseñas de usuarios de prueba
UPDATE usuarios 
SET password_hash = 'demo123' 
WHERE email IN (
    'admin@lineup.test',
    'juan@lineup.test',
    'carlos@lineup.test',
    'luis@lineup.test',
    'marco@lineup.test',
    'ana@lineup.test',
    'pedro@lineup.test'
);

-- Verificar actualización
SELECT id_usuario, nombre, apellido, email, password_hash, tipo_usuario 
FROM usuarios 
ORDER BY tipo_usuario, nombre;
