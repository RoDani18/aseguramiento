<?php
require_once __DIR__ . '/../Service/InventarioService.php';
require_once __DIR__ . '/../../config/database.php';

class InventarioController {
    private $inventarioService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->inventarioService = new InventarioService($db);
    }

    public function listar() {
        $inventario = $this->inventarioService->obtenerTodoElInventario();
        require_once __DIR__ . '/../View/inventario/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombreProducto = $_POST['nombreProducto'];
            $cantidad = $_POST['cantidad'];
            $fechaIngreso = $_POST['fechaIngreso'];
            $sucursalID = $_POST['sucursalID'];
            $this->inventarioService->crearInventario($nombreProducto, $cantidad, $fechaIngreso, $sucursalID);
            header("Location: index.php?action=listar&entity=inventario");
        } else {
            require_once __DIR__ . '/../View/inventario/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombreProducto = $_POST['nombreProducto'];
            $cantidad = $_POST['cantidad'];
            $fechaIngreso = $_POST['fechaIngreso'];
            $sucursalID = $_POST['sucursalID'];
            $this->inventarioService->actualizarInventario($id, $nombreProducto, $cantidad, $fechaIngreso, $sucursalID);
            header("Location: index.php?action=listar&entity=inventario");
        } else {
            $inventario = $this->inventarioService->obtenerInventarioPorId($id);
            require_once __DIR__ . '/../View/inventario/editar.php';
        }
    }

    public function eliminar($id) {
        $this->inventarioService->eliminarInventario($id);
        header("Location: index.php?action=listar&entity=inventario");
    }
}