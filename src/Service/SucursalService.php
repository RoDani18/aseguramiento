<?php
require_once __DIR__ . '/../Model/Sucursal.php';

class SucursalService {
    private $sucursalModel;

    public function __construct($db) {
        $this->sucursalModel = new Sucursal($db);
    }

    public function obtenerTodasLasSucursales() {
        return $this->sucursalModel->findAll();
    }

    public function obtenerSucursalPorId($id) {
        return $this->sucursalModel->findById($id);
    }

    public function crearSucursal($nombre, $direccion) {
        $this->sucursalModel->Nombre = $nombre;
        $this->sucursalModel->Direccion = $direccion;
        return $this->sucursalModel->create();
    }

    public function actualizarSucursal($id, $nombre, $direccion) {
        $this->sucursalModel->SucursalID = $id;
        $this->sucursalModel->Nombre = $nombre;
        $this->sucursalModel->Direccion = $direccion;
        return $this->sucursalModel->update();
    }

    public function eliminarSucursal($id) {
        $this->sucursalModel->SucursalID = $id;
        return $this->sucursalModel->delete();
    }
}