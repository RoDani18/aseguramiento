<?php
require_once __DIR__ . '/../Service/PedidoService.php';
require_once __DIR__ . '/../../config/database.php';

class PedidoController {
    private $pedidoService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->pedidoService = new PedidoService($db);
    }

    public function listar() {
        $pedidos = $this->pedidoService->obtenerTodosLosPedidos();
        require_once __DIR__ . '/../View/pedido/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $fechaPedido = $_POST['fechaPedido'];
            $empleadoID = $_POST['empleadoID'];
            $this->pedidoService->crearPedido($fechaPedido, $empleadoID);
            header("Location: index.php?action=listar&entity=pedido");
        } else {
            require_once __DIR__ . '/../View/pedido/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $fechaPedido = $_POST['fechaPedido'];
            $empleadoID = $_POST['empleadoID'];
            $this->pedidoService->actualizarPedido($id, $fechaPedido, $empleadoID);
            header("Location: index.php?action=listar&entity=pedido");
        } else {
            $pedido = $this->pedidoService->obtenerPedidoPorId($id);
            require_once __DIR__ . '/../View/pedido/editar.php';
        }
    }

    public function eliminar($id) {
        $this->pedidoService->eliminarPedido($id);
        header("Location: index.php?action=listar&entity=pedido");
    }
}