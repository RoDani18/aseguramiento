<?php
require_once __DIR__ . '/../Model/Empleado.php';

class EmpleadoService {
    private $empleadoModel;

    public function __construct($db) {
        $this->empleadoModel = new Empleado($db);
    }

    public function obtenerTodosLosEmpleados() {
        return $this->empleadoModel->findAll();
    }

    public function obtenerEmpleadosPorSucursal($sucursalId) {
        return $this->empleadoModel->findBySucursal($sucursalId);
    }

    public function obtenerEmpleadoPorId($id) {
        return $this->empleadoModel->findById($id);
    }

    public function crearEmpleado($nombre, $apellido, $posicion, $fechaContratacion, $salario, $sucursalId) {
        $this->empleadoModel->Nombre = $nombre;
        $this->empleadoModel->Apellido = $apellido;
        $this->empleadoModel->Posicion = $posicion;
        $this->empleadoModel->FechaContratacion = $fechaContratacion;
        $this->empleadoModel->Salario = $salario;
        $this->empleadoModel->SucursalID = $sucursalId;
        return $this->empleadoModel->create();
    }

    public function actualizarEmpleado($id, $nombre, $apellido, $posicion, $fechaContratacion, $salario, $sucursalId) {
        $this->empleadoModel->EmpleadoID = $id;
        $this->empleadoModel->Nombre = $nombre;
        $this->empleadoModel->Apellido = $apellido;
        $this->empleadoModel->Posicion = $posicion;
        $this->empleadoModel->FechaContratacion = $fechaContratacion;
        $this->empleadoModel->Salario = $salario;
        $this->empleadoModel->SucursalID = $sucursalId;
        return $this->empleadoModel->update();
    }

    public function eliminarEmpleado($id) {
        $this->empleadoModel->EmpleadoID = $id;
        return $this->empleadoModel->delete();
    }
}