<?php
class HorasTrabajadas {
    private $conn;
    private $table_name = "HorasTrabajadas";

    public $RegistroID;
    public $EmpleadoID;
    public $Fecha;
    public $HorasTrabajadas;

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
        $query = "SELECT * FROM " . $this->table_name . " WHERE RegistroID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (EmpleadoID, Fecha, HorasTrabajadas) VALUES (:EmpleadoID, :Fecha, :HorasTrabajadas)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':EmpleadoID', $this->EmpleadoID);
        $stmt->bindParam(':Fecha', $this->Fecha);
        $stmt->bindParam(':HorasTrabajadas', $this->HorasTrabajadas);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET EmpleadoID = :EmpleadoID, Fecha = :Fecha, HorasTrabajadas = :HorasTrabajadas WHERE RegistroID = :RegistroID";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':EmpleadoID', $this->EmpleadoID);
        $stmt->bindParam(':Fecha', $this->Fecha);
        $stmt->bindParam(':HorasTrabajadas', $this->HorasTrabajadas);
        $stmt->bindParam(':RegistroID', $this->RegistroID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE RegistroID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->RegistroID);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}