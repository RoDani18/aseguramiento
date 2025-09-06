<?php
require_once __DIR__ . '/../Model/Factura.php';
require_once __DIR__ . '/../Service/PedidoService.php';
require_once __DIR__ . '/../Service/DetallePedidoService.php';

class FacturaService {
    private $facturaModel;
    private $pedidoService;
    private $detallePedidoService;

    public function __construct($db) {
        $this->facturaModel = new Factura($db);
        $this->pedidoService = new PedidoService($db);
        $this->detallePedidoService = new DetallePedidoService($db);
    }

    public function obtenerTodasLasFacturas() {
        return $this->facturaModel->findAllWithPedidoInfo();
    }

    public function obtenerFacturaPorId($id) {
        return $this->facturaModel->findById($id);
    }

    public function crearFactura($pedidoId, $fechaFactura, $montoTotal, $nit, $descripcion, $metodoPago, $sucursalId) {
        $this->facturaModel->PedidoID = $pedidoId;
        $this->facturaModel->FechaFactura = $fechaFactura;
        $this->facturaModel->MontoTotal = $montoTotal;
        // Usamos el campo Impuestos para almacenar el NIT como entero o "Consumidor Final"
        $this->facturaModel->Impuestos = ($nit && is_numeric($nit)) ? intval($nit) : 'Consumidor Final';
        $this->facturaModel->MetodoPago = $metodoPago;
        $this->facturaModel->SucursalID = $sucursalId;
        return $this->facturaModel->create();
    }

    public function actualizarFactura($id, $pedidoId, $fechaFactura, $montoTotal, $nit, $descripcion, $metodoPago, $sucursalId) {
        $this->facturaModel->FacturaID = $id;
        $this->facturaModel->PedidoID = $pedidoId;
        $this->facturaModel->FechaFactura = $fechaFactura;
        $this->facturaModel->MontoTotal = $montoTotal;
        // Usamos el campo Impuestos para almacenar el NIT como entero o "Consumidor Final"
        $this->facturaModel->Impuestos = ($nit && is_numeric($nit)) ? intval($nit) : 'Consumidor Final';
        $this->facturaModel->MetodoPago = $metodoPago;
        $this->facturaModel->SucursalID = $sucursalId;
        return $this->facturaModel->update();
    }

    public function obtenerDetallesPedidoParaFactura($pedidoId) {
        return $this->detallePedidoService->obtenerDetallesPorPedido($pedidoId);
    }

    public function calcularTotalPedido($pedidoId) {
        $detalles = $this->obtenerDetallesPedidoParaFactura($pedidoId);
        $total = 0;
        if ($detalles && $detalles->rowCount() > 0) {
            while ($detalle = $detalles->fetch(PDO::FETCH_ASSOC)) {
                $total += $detalle['Cantidad'] * $detalle['PrecioUnitario'];
            }
        }
        return $total;
    }

    public function eliminarFactura($id) {
        $this->facturaModel->FacturaID = $id;
        return $this->facturaModel->delete();
    }
}