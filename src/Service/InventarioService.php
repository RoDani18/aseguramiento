<?php
require_once __DIR__ . '/../Model/Inventario.php';

class InventarioService {
    private $inventarioModel;

    public function __construct($db) {
        $this->inventarioModel = new Inventario($db);
    }

    public function obtenerTodoElInventario() {
        return $this->inventarioModel->findAll();
    }

    public function obtenerInventarioPorSucursal($sucursalId) {
        return $this->inventarioModel->findBySucursal($sucursalId);
    }

    public function obtenerInventarioPorId($id) {
        return $this->inventarioModel->findById($id);
    }

    public function crearInventario($nombreProducto, $cantidad, $fechaIngreso, $sucursalID) {
        $this->inventarioModel->NombreProducto = $nombreProducto;
        $this->inventarioModel->Cantidad = $cantidad;
        $this->inventarioModel->FechaIngreso = $fechaIngreso;
        $this->inventarioModel->SucursalID = $sucursalID;
        return $this->inventarioModel->create();
    }

    public function actualizarInventario($id, $nombreProducto, $cantidad, $fechaIngreso, $sucursalID) {
        $this->inventarioModel->InventarioID = $id;
        $this->inventarioModel->NombreProducto = $nombreProducto;
        $this->inventarioModel->Cantidad = $cantidad;
        $this->inventarioModel->FechaIngreso = $fechaIngreso;
        $this->inventarioModel->SucursalID = $sucursalID;
        return $this->inventarioModel->update();
    }

    public function eliminarInventario($id) {
        $this->inventarioModel->InventarioID = $id;
        return $this->inventarioModel->delete();
    }
}