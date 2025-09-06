<?php
class Factura {
    private $conn;
    private $table_name = "Factura";

    public $FacturaID;
    public $PedidoID;
    public $FechaFactura;
    public $MontoTotal;
    public $Impuestos; // Usaremos este campo para almacenar NIT temporalmente
    public $MetodoPago;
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

    public function findAllWithPedidoInfo() {
        $query = "SELECT f.*, p.FechaPedido, e.Nombre as EmpleadoNombre, e.Apellido as EmpleadoApellido, s.Nombre as SucursalNombre
                  FROM " . $this->table_name . " f 
                  LEFT JOIN Pedido p ON f.PedidoID = p.PedidoID
                  LEFT JOIN Empleado e ON p.EmpleadoID = e.EmpleadoID
                  LEFT JOIN Sucursal s ON f.SucursalID = s.SucursalID
                  ORDER BY f.FechaFactura DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE FacturaID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (PedidoID, FechaFactura, MontoTotal, Impuestos, MetodoPago, SucursalID) 
                  VALUES (:PedidoID, :FechaFactura, :MontoTotal, :Impuestos, :MetodoPago, :SucursalID)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':PedidoID', $this->PedidoID);
        $stmt->bindParam(':FechaFactura', $this->FechaFactura);
        $stmt->bindParam(':MontoTotal', $this->MontoTotal);
        $stmt->bindParam(':Impuestos', $this->Impuestos);
        $stmt->bindParam(':MetodoPago', $this->MetodoPago);
        $stmt->bindParam(':SucursalID', $this->SucursalID);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET PedidoID = :PedidoID, FechaFactura = :FechaFactura, MontoTotal = :MontoTotal, Impuestos = :Impuestos, MetodoPago = :MetodoPago, SucursalID = :SucursalID 
                  WHERE FacturaID = :FacturaID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':PedidoID', $this->PedidoID);
        $stmt->bindParam(':FechaFactura', $this->FechaFactura);
        $stmt->bindParam(':MontoTotal', $this->MontoTotal);
        $stmt->bindParam(':Impuestos', $this->Impuestos);
        $stmt->bindParam(':MetodoPago', $this->MetodoPago);
        $stmt->bindParam(':SucursalID', $this->SucursalID);
        $stmt->bindParam(':FacturaID', $this->FacturaID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE FacturaID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->FacturaID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}