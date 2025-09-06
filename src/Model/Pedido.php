<?php
class Pedido {
    private $conn;
    private $table_name = "Pedido";

    public $PedidoID;
    public $FechaPedido;
    public $EmpleadoID;
    public $SucursalID;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getConnection() {
        return $this->conn;
    }

    public function findAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE PedidoID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (FechaPedido, EmpleadoID, SucursalID) VALUES (:FechaPedido, :EmpleadoID, :SucursalID)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':FechaPedido', $this->FechaPedido);
        $stmt->bindParam(':EmpleadoID', $this->EmpleadoID);
        $stmt->bindParam(':SucursalID', $this->SucursalID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET FechaPedido = :FechaPedido, EmpleadoID = :EmpleadoID, SucursalID = :SucursalID WHERE PedidoID = :PedidoID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':FechaPedido', $this->FechaPedido);
        $stmt->bindParam(':EmpleadoID', $this->EmpleadoID);
        $stmt->bindParam(':SucursalID', $this->SucursalID);
        $stmt->bindParam(':PedidoID', $this->PedidoID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE PedidoID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->PedidoID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}