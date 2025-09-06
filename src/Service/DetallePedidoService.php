<?php
require_once __DIR__ . '/../Model/DetallePedido.php';

class DetallePedidoService {
    private $detallePedidoModel;

    public function __construct($db) {
        $this->detallePedidoModel = new DetallePedido($db);
    }

    public function obtenerTodosLosDetalles() {
        return $this->detallePedidoModel->findAll();
    }

    public function obtenerDetallePorId($id) {
        return $this->detallePedidoModel->findById($id);
    }

    public function obtenerDetallesPorPedido($pedidoId) {
        return $this->detallePedidoModel->findByPedido($pedidoId);
    }

    public function crearDetalle($pedidoId, $menuId, $cantidad, $precioUnitario) {
        $this->detallePedidoModel->PedidoID = $pedidoId;
        $this->detallePedidoModel->MenuID = $menuId;
        $this->detallePedidoModel->Cantidad = $cantidad;
        $this->detallePedidoModel->PrecioUnitario = $precioUnitario;
        return $this->detallePedidoModel->create();
    }

    public function actualizarDetalle($id, $pedidoId, $menuId, $cantidad, $precioUnitario) {
        $this->detallePedidoModel->DetalleID = $id;
        $this->detallePedidoModel->PedidoID = $pedidoId;
        $this->detallePedidoModel->MenuID = $menuId;
        $this->detallePedidoModel->Cantidad = $cantidad;
        $this->detallePedidoModel->PrecioUnitario = $precioUnitario;
        return $this->detallePedidoModel->update();
    }

    public function eliminarDetalle($id) {
        $this->detallePedidoModel->DetalleID = $id;
        return $this->detallePedidoModel->delete();
    }
}