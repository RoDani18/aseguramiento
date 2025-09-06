-- Script SQL para actualizar la tabla users y añadir sistema de roles
-- Ejecutar este script en la base de datos pizzeria

-- Verificar si las columnas ya existen antes de agregarlas
-- (Opcional: puedes verificar manualmente primero)

-- Primero, agregar la columna id como clave primaria auto-incremental si no existe
-- Esto es necesario para el sistema de gestión de usuarios
SET @exist := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_NAME = 'users' AND COLUMN_NAME = 'id' AND TABLE_SCHEMA = 'pizzeria');
SET @sqlstmt := IF(@exist = 0, 'ALTER TABLE users ADD COLUMN id INT AUTO_INCREMENT PRIMARY KEY FIRST', 'SELECT "Column id already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Agregar columnas para el sistema de roles si no existen
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS email VARCHAR(255) NULL,
ADD COLUMN IF NOT EXISTS rol ENUM('admin', 'empleado', 'gerente') NOT NULL DEFAULT 'empleado',
ADD COLUMN IF NOT EXISTS fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;

-- Crear un usuario administrador por defecto si no existe
-- Cambiar 'admin' y 'admin123' por las credenciales que desees
INSERT IGNORE INTO users (username, Password, email, rol, activo, fecha_creacion) 
VALUES ('admin', 'admin123', 'admin@pizzeria.com', 'admin', 1, NOW());

-- Actualizar usuarios existentes para que tengan rol 'empleado' por defecto
UPDATE users SET rol = 'empleado' WHERE rol IS NULL OR rol = '';
UPDATE users SET activo = 1 WHERE activo IS NULL;

-- Opcional: Crear índices para mejorar el rendimiento
CREATE INDEX IF NOT EXISTS idx_users_rol ON users(rol);
CREATE INDEX IF NOT EXISTS idx_users_activo ON users(activo);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);

-- Mostrar información sobre los cambios
SELECT 'Script ejecutado exitosamente. Tabla users actualizada con sistema de roles.' as mensaje;