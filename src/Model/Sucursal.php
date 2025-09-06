<?php
class Sucursal {
    private $conn;
    private $table_name = "Sucursal";

    public $SucursalID;
    public $Nombre;
    public $Direccion;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE SucursalID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (Nombre, Direccion) VALUES (:Nombre, :Direccion)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':Nombre', $this->Nombre);
        $stmt->bindParam(':Direccion', $this->Direccion);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET Nombre = :Nombre, Direccion = :Direccion WHERE SucursalID = :SucursalID";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':Nombre', $this->Nombre);
        $stmt->bindParam(':Direccion', $this->Direccion);
        $stmt->bindParam(':SucursalID', $this->SucursalID);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE SucursalID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->SucursalID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}