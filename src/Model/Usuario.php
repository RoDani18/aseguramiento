<?php
class Usuario {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $password;
    public $email;
    public $rol;
    public $fecha_creacion;
    public $activo;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findAll() {
        $query = "SELECT username, email, rol, fecha_creacion, activo FROM " . $this->table_name . " ORDER BY fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findById($username) {
        $query = "SELECT username, email, rol, fecha_creacion, activo FROM " . $this->table_name . " WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function authenticate($username, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username AND Password = :password AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (username, Password, email, rol, fecha_creacion, activo) 
                  VALUES (:username, :password, :email, :rol, NOW(), :activo)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':rol', $this->rol);
        $stmt->bindParam(':activo', $this->activo);
        
        if ($stmt->execute()) {
            return $this->username; // Retornar username en lugar de lastInsertId
        }
        return false;
    }

    public function update() {
        // Update without password if not provided
        if (!empty($this->password)) {
            $query = "UPDATE " . $this->table_name . " 
                      SET Password = :password, email = :email, rol = :rol, activo = :activo 
                      WHERE username = :username";
        } else {
            $query = "UPDATE " . $this->table_name . " 
                      SET email = :email, rol = :rol, activo = :activo 
                      WHERE username = :username";
        }
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':username', $this->username);
        if (!empty($this->password)) {
            $stmt->bindParam(':password', $this->password);
        }
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':rol', $this->rol);
        $stmt->bindParam(':activo', $this->activo);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->username);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function isAdmin() {
        return $this->rol === 'admin';
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>