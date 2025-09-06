<?php
require_once __DIR__ . '/../Model/MenuModel.php';

class MenuService {
    private $menuModel;

    public function __construct($db) {
        $this->menuModel = new Menu($db);
    }

    public function obtenerTodosLosMenus() {
        return $this->menuModel->findAll();
    }

    public function obtenerMenuPorId($id) {
        return $this->menuModel->findById($id);
    }

    public function crearMenu($nombre, $descripcion, $precio, $disponible) {
        $this->menuModel->Nombre = $nombre;
        $this->menuModel->Descripcion = $descripcion;
        $this->menuModel->Precio = $precio;
        $this->menuModel->Disponible = $disponible;
        return $this->menuModel->create();
    }

    public function actualizarMenu($id, $nombre, $descripcion, $precio, $disponible) {
        $this->menuModel->MenuID = $id;
        $this->menuModel->Nombre = $nombre;
        $this->menuModel->Descripcion = $descripcion;
        $this->menuModel->Precio = $precio;
        $this->menuModel->Disponible = $disponible;
        return $this->menuModel->update();
    }

    public function eliminarMenu($id) {
        $this->menuModel->MenuID = $id;
        return $this->menuModel->delete();
    }
}