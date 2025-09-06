<?php
class Inventario {
    private $conn;
    private $table_name = "Inventario";

    public $InventarioID;
    public $NombreProducto;
    public $Cantidad;
    public $FechaIngreso;
    public $SucursalID;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findBySucursal($sucursalId) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE SucursalID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $sucursalId);
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE InventarioID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (NombreProducto, Cantidad, FechaIngreso, SucursalID) VALUES (:NombreProducto, :Cantidad, :FechaIngreso, :SucursalID)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':NombreProducto', $this->NombreProducto);
        $stmt->bindParam(':Cantidad', $this->Cantidad);
        $stmt->bindParam(':FechaIngreso', $this->FechaIngreso);
        $stmt->bindParam(':SucursalID', $this->SucursalID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET NombreProducto = :NombreProducto, Cantidad = :Cantidad, FechaIngreso = :FechaIngreso, SucursalID = :SucursalID WHERE InventarioID = :InventarioID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':NombreProducto', $this->NombreProducto);
        $stmt->bindParam(':Cantidad', $this->Cantidad);
        $stmt->bindParam(':FechaIngreso', $this->FechaIngreso);
        $stmt->bindParam(':SucursalID', $this->SucursalID);
        $stmt->bindParam(':InventarioID', $this->InventarioID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE InventarioID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->InventarioID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}