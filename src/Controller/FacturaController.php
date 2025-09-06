<?php
require_once __DIR__ . '/../Service/FacturaService.php';
require_once __DIR__ . '/../../config/database.php';

class FacturaController {
    private $facturaService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->facturaService = new FacturaService($db);
    }

    public function listar() {
        $facturas = $this->facturaService->obtenerTodasLasFacturas();
        require_once __DIR__ . '/../View/factura/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $pedidoId = $_POST['pedido_id'];
            $fechaFactura = $_POST['fecha_factura'];
            $montoTotal = $_POST['monto_total'];
            $impuestos = $_POST['impuestos'];
            $metodoPago = $_POST['metodo_pago'];
            $sucursalId = $_POST['sucursal_id'];
            $this->facturaService->crearFactura($pedidoId, $fechaFactura, $montoTotal, $impuestos, $metodoPago, $sucursalId);
            header("Location: index.php?action=listar&entity=factura");
        } else {
            require_once __DIR__ . '/../View/factura/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $pedidoId = $_POST['pedido_id'];
            $fechaFactura = $_POST['fecha_factura'];
            $montoTotal = $_POST['monto_total'];
            $impuestos = $_POST['impuestos'];
            $metodoPago = $_POST['metodo_pago'];
            $sucursalId = $_POST['sucursal_id'];
            $this->facturaService->actualizarFactura($id, $pedidoId, $fechaFactura, $montoTotal, $impuestos, $metodoPago, $sucursalId);
            header("Location: index.php?action=listar&entity=factura");
        } else {
            $factura = $this->facturaService->obtenerFacturaPorId($id);
            require_once __DIR__ . '/../View/factura/editar.php';
        }
    }

    public function eliminar($id) {
        $this->facturaService->eliminarFactura($id);
        header("Location: index.php?action=listar&entity=factura");
    }
}