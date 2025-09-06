<?php
require_once __DIR__ . '/../Model/Usuario.php';

class UsuarioService {
    private $usuarioModel;

    public function __construct($db) {
        $this->usuarioModel = new Usuario($db);
    }

    public function obtenerTodosLosUsuarios() {
        return $this->usuarioModel->findAll();
    }

    public function obtenerUsuarioPorId($username) {
        return $this->usuarioModel->findById($username);
    }

    public function obtenerUsuarioPorNombre($username) {
        return $this->usuarioModel->findByUsername($username);
    }

    public function autenticarUsuario($username, $password) {
        return $this->usuarioModel->authenticate($username, $password);
    }

    public function crearUsuario($username, $password, $email, $rol = 'empleado', $activo = 1) {
        // Validar que el nombre de usuario no exista
        if ($this->obtenerUsuarioPorNombre($username)) {
            return ['success' => false, 'message' => 'El nombre de usuario ya existe'];
        }

        // Validar email único si se proporciona
        if (!empty($email)) {
            $query = "SELECT username FROM users WHERE email = :email";
            $stmt = $this->usuarioModel->getConnection()->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'El email ya está en uso'];
            }
        }

        $this->usuarioModel->username = $username;
        $this->usuarioModel->password = $password; // En producción, usar hash
        $this->usuarioModel->email = $email;
        $this->usuarioModel->rol = $rol;
        $this->usuarioModel->activo = $activo;

        $userId = $this->usuarioModel->create();
        if ($userId) {
            return ['success' => true, 'message' => 'Usuario creado exitosamente', 'user_id' => $userId];
        }
        return ['success' => false, 'message' => 'Error al crear el usuario'];
    }

    public function actualizarUsuario($originalUsername, $username, $password, $email, $rol, $activo) {
        // Validar que el nombre de usuario no exista en otro usuario (solo si está cambiando)
        if ($originalUsername !== $username) {
            $existingUser = $this->obtenerUsuarioPorNombre($username);
            if ($existingUser) {
                return ['success' => false, 'message' => 'El nombre de usuario ya existe'];
            }
        }

        // Validar email único si se proporciona
        if (!empty($email)) {
            $query = "SELECT username FROM users WHERE email = :email AND username != :username";
            $stmt = $this->usuarioModel->getConnection()->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':username', $originalUsername);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'El email ya está en uso'];
            }
        }

        $this->usuarioModel->username = $originalUsername; // Usar el username original para la condición WHERE
        $this->usuarioModel->password = $password; // Solo actualizar si no está vacío
        $this->usuarioModel->email = $email;
        $this->usuarioModel->rol = $rol;
        $this->usuarioModel->activo = $activo;

        if ($this->usuarioModel->update()) {
            // Si el username cambió, necesitamos hacer un update adicional
            if ($originalUsername !== $username) {
                $query = "UPDATE users SET username = :new_username WHERE username = :old_username";
                $stmt = $this->usuarioModel->getConnection()->prepare($query);
                $stmt->bindParam(':new_username', $username);
                $stmt->bindParam(':old_username', $originalUsername);
                $stmt->execute();
            }
            return ['success' => true, 'message' => 'Usuario actualizado exitosamente'];
        }
        return ['success' => false, 'message' => 'Error al actualizar el usuario'];
    }

    public function eliminarUsuario($username) {
        // No permitir eliminar al último admin
        if ($this->esUltimoAdmin($username)) {
            return ['success' => false, 'message' => 'No se puede eliminar el último administrador del sistema'];
        }

        $this->usuarioModel->username = $username;
        if ($this->usuarioModel->delete()) {
            return ['success' => true, 'message' => 'Usuario eliminado exitosamente'];
        }
        return ['success' => false, 'message' => 'Error al eliminar el usuario'];
    }

    public function cambiarEstadoUsuario($username, $activo) {
        // No permitir desactivar al último admin
        if (!$activo && $this->esUltimoAdmin($username)) {
            return ['success' => false, 'message' => 'No se puede desactivar el último administrador del sistema'];
        }

        $query = "UPDATE users SET activo = :activo WHERE username = :username";
        $stmt = $this->usuarioModel->getConnection()->prepare($query);
        $stmt->bindParam(':activo', $activo);
        $stmt->bindParam(':username', $username);

        if ($stmt->execute()) {
            $estado = $activo ? 'activado' : 'desactivado';
            return ['success' => true, 'message' => "Usuario $estado exitosamente"];
        }
        return ['success' => false, 'message' => 'Error al cambiar el estado del usuario'];
    }

    private function esUltimoAdmin($username) {
        $query = "SELECT COUNT(*) as total FROM users WHERE rol = 'admin' AND activo = 1";
        $stmt = $this->usuarioModel->getConnection()->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $totalAdmins = $result['total'];
        
        // Si hay solo un admin y es el que se está intentando eliminar/desactivar
        if ($totalAdmins == 1) {
            $query = "SELECT rol FROM users WHERE username = :username AND rol = 'admin' AND activo = 1";
            $stmt = $this->usuarioModel->getConnection()->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        }
        
        return false;
    }

    public function obtenerRolesDisponibles() {
        return [
            'admin' => 'Administrador',
            'empleado' => 'Empleado',
            'gerente' => 'Gerente'
        ];
    }
}
?>