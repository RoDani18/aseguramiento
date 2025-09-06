<?php
class DetallePedido {
    private $conn;
    private $table_name = "DetallePedido";

    public $DetalleID;
    public $PedidoID;
    public $MenuID;
    public $Cantidad;
    public $PrecioUnitario;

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
        $query = "SELECT * FROM " . $this->table_name . " WHERE DetalleID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByPedido($pedidoId) {
        $query = "SELECT dp.*, m.Nombre as MenuNombre, m.Precio 
                  FROM " . $this->table_name . " dp 
                  LEFT JOIN Menu m ON dp.MenuID = m.MenuID 
                  WHERE dp.PedidoID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $pedidoId);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (PedidoID, MenuID, Cantidad, PrecioUnitario) VALUES (:PedidoID, :MenuID, :Cantidad, :PrecioUnitario)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':PedidoID', $this->PedidoID);
        $stmt->bindParam(':MenuID', $this->MenuID);
        $stmt->bindParam(':Cantidad', $this->Cantidad);
        $stmt->bindParam(':PrecioUnitario', $this->PrecioUnitario);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET PedidoID = :PedidoID, MenuID = :MenuID, Cantidad = :Cantidad, PrecioUnitario = :PrecioUnitario WHERE DetalleID = :DetalleID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':PedidoID', $this->PedidoID);
        $stmt->bindParam(':MenuID', $this->MenuID);
        $stmt->bindParam(':Cantidad', $this->Cantidad);
        $stmt->bindParam(':PrecioUnitario', $this->PrecioUnitario);
        $stmt->bindParam(':DetalleID', $this->DetalleID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE DetalleID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->DetalleID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}