-- Script SQL SIMPLE para corregir la tabla users
-- Ejecutar este script en la base de datos pizzeria

-- Opción 1: Agregar columna id si no existe (método simple)
-- Si da error, continúa con las siguientes líneas

ALTER TABLE users ADD COLUMN id INT AUTO_INCREMENT PRIMARY KEY FIRST;

-- Si la línea anterior da error porque ya existe una clave primaria, ejecuta esto:
-- ALTER TABLE users ADD COLUMN id INT AUTO_INCREMENT UNIQUE FIRST;

-- Agregar las demás columnas necesarias
ALTER TABLE users ADD COLUMN email VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN rol ENUM('admin', 'empleado', 'gerente') NOT NULL DEFAULT 'empleado';
ALTER TABLE users ADD COLUMN fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE users ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;

-- Crear usuario administrador
INSERT INTO users (username, Password, email, rol, activo, fecha_creacion) 
VALUES ('admin', 'admin123', 'admin@pizzeria.com', 'admin', 1, NOW())
ON DUPLICATE KEY UPDATE rol = 'admin', activo = 1;

-- Actualizar usuarios existentes
UPDATE users SET rol = 'empleado' WHERE rol IS NULL OR rol = '';
UPDATE users SET activo = 1 WHERE activo IS NULL;

-- Crear índices
CREATE INDEX idx_users_rol ON users(rol);
CREATE INDEX idx_users_activo ON users(activo);
CREATE INDEX idx_users_email ON users(email);

SELECT 'Script ejecutado exitosamente!' as resultado;