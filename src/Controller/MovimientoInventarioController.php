<?php
require_once __DIR__ . '/../Service/MovimientoInventarioService.php';
require_once __DIR__ . '/../../config/database.php';

class MovimientoInventarioController {
    private $movimientoInventarioService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->movimientoInventarioService = new MovimientoInventarioService($db);
    }

    public function listar() {
        $movimientos = $this->movimientoInventarioService->obtenerTodosLosMovimientos();
        require_once __DIR__ . '/../View/movimiento_inventario/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $inventarioID = $_POST['inventarioID'];
            $tipoMovimiento = $_POST['tipoMovimiento'];
            $cantidad = $_POST['cantidad'];
            $this->movimientoInventarioService->crearMovimiento($inventarioID, $tipoMovimiento, $cantidad);
            header("Location: index.php?action=listar&entity=movimientoinventario");
        } else {
            require_once __DIR__ . '/../View/movimiento_inventario/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $inventarioID = $_POST['inventarioID'];
            $tipoMovimiento = $_POST['tipoMovimiento'];
            $cantidad = $_POST['cantidad'];
            $this->movimientoInventarioService->actualizarMovimiento($id, $inventarioID, $tipoMovimiento, $cantidad);
            header("Location: index.php?action=listar&entity=movimientoinventario");
        } else {
            $movimiento = $this->movimientoInventarioService->obtenerMovimientoPorId($id);
            require_once __DIR__ . '/../View/movimiento_inventario/editar.php';
        }
    }

    public function eliminar($id) {
        $this->movimientoInventarioService->eliminarMovimiento($id);
        header("Location: index.php?action=listar&entity=movimientoinventario");
    }
}