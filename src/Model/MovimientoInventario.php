<?php
class MovimientoInventario {
    private $conn;
    private $table_name = "MovimientoInventario";

    public $MovimientoID;
    public $InventarioID;
    public $FechaMovimiento;
    public $TipoMovimiento;
    public $Cantidad;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findAllWithProductNames() {
        $query = "SELECT m.*, i.NombreProducto 
                  FROM " . $this->table_name . " m 
                  LEFT JOIN Inventario i ON m.InventarioID = i.InventarioID 
                  ORDER BY m.FechaMovimiento DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE MovimientoID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (InventarioID, TipoMovimiento, Cantidad) VALUES (:InventarioID, :TipoMovimiento, :Cantidad)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':InventarioID', $this->InventarioID);
        $stmt->bindParam(':TipoMovimiento', $this->TipoMovimiento);
        $stmt->bindParam(':Cantidad', $this->Cantidad);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET InventarioID = :InventarioID, TipoMovimiento = :TipoMovimiento, Cantidad = :Cantidad WHERE MovimientoID = :MovimientoID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':InventarioID', $this->InventarioID);
        $stmt->bindParam(':TipoMovimiento', $this->TipoMovimiento);
        $stmt->bindParam(':Cantidad', $this->Cantidad);
        $stmt->bindParam(':MovimientoID', $this->MovimientoID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE MovimientoID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->MovimientoID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}