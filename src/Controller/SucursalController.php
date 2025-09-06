<?php
require_once __DIR__ . '/../Service/SucursalService.php';
require_once __DIR__ . '/../../config/database.php';

class SucursalController {
    private $sucursalService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->sucursalService = new SucursalService($db);
    }

    public function listar() {
        $sucursales = $this->sucursalService->obtenerTodasLasSucursales();
        require_once __DIR__ . '/../View/sucursal/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $direccion = $_POST['direccion'];
            $this->sucursalService->crearSucursal($nombre, $direccion);
            header("Location: index.php?action=listar");
        } else {
            require_once __DIR__ . '/../View/sucursal/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $direccion = $_POST['direccion'];
            $this->sucursalService->actualizarSucursal($id, $nombre, $direccion);
            header("Location: index.php?action=listar");
        } else {
            $sucursal = $this->sucursalService->obtenerSucursalPorId($id);
            require_once __DIR__ . '/../View/sucursal/editar.php';
        }
    }

    public function eliminar($id) {
        $this->sucursalService->eliminarSucursal($id);
        header("Location: index.php?action=listar");
    }
}