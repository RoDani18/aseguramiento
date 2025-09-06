<?php
require_once __DIR__ . '/../Service/DetallePedidoService.php';
require_once __DIR__ . '/../../config/database.php';

class DetallePedidoController {
    private $detallePedidoService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->detallePedidoService = new DetallePedidoService($db);
    }

    public function listar() {
        $detalles = $this->detallePedidoService->obtenerTodosLosDetalles();
        require_once __DIR__ . '/../View/detallepedido/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $pedidoId = $_POST['pedido_id'];
            $menuId = $_POST['menu_id'];
            $cantidad = $_POST['cantidad'];
            $precioUnitario = $_POST['precio_unitario'];
            $this->detallePedidoService->crearDetalle($pedidoId, $menuId, $cantidad, $precioUnitario);
            header("Location: index.php?action=listar&entity=detallepedido");
        } else {
            require_once __DIR__ . '/../View/detallepedido/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $pedidoId = $_POST['pedido_id'];
            $menuId = $_POST['menu_id'];
            $cantidad = $_POST['cantidad'];
            $precioUnitario = $_POST['precio_unitario'];
            $this->detallePedidoService->actualizarDetalle($id, $pedidoId, $menuId, $cantidad, $precioUnitario);
            header("Location: index.php?action=listar&entity=detallepedido");
        } else {
            $detalle = $this->detallePedidoService->obtenerDetallePorId($id);
            require_once __DIR__ . '/../View/detallepedido/editar.php';
        }
    }

    public function eliminar($id) {
        $this->detallePedidoService->eliminarDetalle($id);
        header("Location: index.php?action=listar&entity=detallepedido");
    }
}