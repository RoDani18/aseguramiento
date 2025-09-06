-- Script SQL SIMPLIFICADO para actualizar la tabla users
-- Ejecutar línea por línea en phpMyAdmin si es necesario

-- 1. Agregar las columnas necesarias una por una (ignora errores si ya existen)
ALTER TABLE users ADD COLUMN email VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN rol ENUM('admin', 'empleado', 'gerente') NOT NULL DEFAULT 'empleado';
ALTER TABLE users ADD COLUMN fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE users ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;

-- 2. Crear usuario administrador (ignora si ya existe)
INSERT INTO users (username, Password, email, rol, activo) 
VALUES ('admin', 'admin123', 'admin@pizzeria.com', 'admin', 1)
ON DUPLICATE KEY UPDATE rol = 'admin', activo = 1;

-- 3. Actualizar usuarios existentes
UPDATE users SET rol = 'empleado' WHERE rol IS NULL OR rol = '';
UPDATE users SET activo = 1 WHERE activo IS NULL;

-- 4. Mostrar resultado
SELECT 'Actualización completada' as resultado;