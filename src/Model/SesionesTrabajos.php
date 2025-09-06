<?php
class SesionesTrabajos {
    private $conn;
    private $table_name = "SesionesTrabajos";

    public $SesionID;
    public $EmpleadoID;
    public $FechaEntrada;
    public $FechaSalida;
    public $HorasTrabajadas;
    public $Estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getConnection() {
        return $this->conn;
    }

    public function findAll() {
        $query = "SELECT st.*, e.Nombre, e.Apellido 
                  FROM " . $this->table_name . " st 
                  LEFT JOIN Empleado e ON st.EmpleadoID = e.EmpleadoID 
                  ORDER BY st.FechaEntrada DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function findByEmpleado($empleadoId) {
        $query = "SELECT st.*, e.Nombre, e.Apellido 
                  FROM " . $this->table_name . " st 
                  LEFT JOIN Empleado e ON st.EmpleadoID = e.EmpleadoID 
                  WHERE st.EmpleadoID = ? 
                  ORDER BY st.FechaEntrada DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $empleadoId);
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE SesionID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findSesionActiva($empleadoId) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE EmpleadoID = ? AND Estado = 'activa' ORDER BY FechaEntrada DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $empleadoId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (EmpleadoID, FechaEntrada, Estado) VALUES (:EmpleadoID, :FechaEntrada, :Estado)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':EmpleadoID', $this->EmpleadoID);
        $stmt->bindParam(':FechaEntrada', $this->FechaEntrada);
        $stmt->bindParam(':Estado', $this->Estado);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function finalizarSesion() {
        $query = "UPDATE " . $this->table_name . " SET FechaSalida = :FechaSalida, HorasTrabajadas = :HorasTrabajadas, Estado = 'finalizada' WHERE SesionID = :SesionID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':FechaSalida', $this->FechaSalida);
        $stmt->bindParam(':HorasTrabajadas', $this->HorasTrabajadas);
        $stmt->bindParam(':SesionID', $this->SesionID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET EmpleadoID = :EmpleadoID, FechaEntrada = :FechaEntrada, FechaSalida = :FechaSalida, HorasTrabajadas = :HorasTrabajadas, Estado = :Estado WHERE SesionID = :SesionID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':EmpleadoID', $this->EmpleadoID);
        $stmt->bindParam(':FechaEntrada', $this->FechaEntrada);
        $stmt->bindParam(':FechaSalida', $this->FechaSalida);
        $stmt->bindParam(':HorasTrabajadas', $this->HorasTrabajadas);
        $stmt->bindParam(':Estado', $this->Estado);
        $stmt->bindParam(':SesionID', $this->SesionID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE SesionID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->SesionID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getTotalHorasPorEmpleado($empleadoId, $fechaInicio = null, $fechaFin = null) {
        $query = "SELECT SUM(HorasTrabajadas) as TotalHoras FROM " . $this->table_name . " WHERE EmpleadoID = ? AND Estado = 'finalizada'";
        
        if ($fechaInicio && $fechaFin) {
            $query .= " AND DATE(FechaEntrada) BETWEEN ? AND ?";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $empleadoId);
        
        if ($fechaInicio && $fechaFin) {
            $stmt->bindParam(2, $fechaInicio);
            $stmt->bindParam(3, $fechaFin);
        }
        
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['TotalHoras'] ?? 0;
    }
}