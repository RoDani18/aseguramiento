<?php
require_once __DIR__ . '/../Model/Pedido.php';

class PedidoService {
    private $pedidoModel;

    public function __construct($db) {
        $this->pedidoModel = new Pedido($db);
    }

    public function obtenerTodosLosPedidos() {
        return $this->pedidoModel->findAll();
    }

    public function obtenerPedidoPorId($id) {
        return $this->pedidoModel->findById($id);
    }

    public function crearPedido($fechaPedido, $empleadoID, $sucursalID) {
        $this->pedidoModel->FechaPedido = $fechaPedido;
        $this->pedidoModel->EmpleadoID = $empleadoID;
        $this->pedidoModel->SucursalID = $sucursalID;
        if ($this->pedidoModel->create()) {
            // Retornar el ID del pedido creado
            return $this->pedidoModel->getConnection()->lastInsertId();
        }
        return false;
    }

    public function actualizarPedido($id, $fechaPedido, $empleadoID, $sucursalID) {
        $this->pedidoModel->PedidoID = $id;
        $this->pedidoModel->FechaPedido = $fechaPedido;
        $this->pedidoModel->EmpleadoID = $empleadoID;
        $this->pedidoModel->SucursalID = $sucursalID;
        return $this->pedidoModel->update();
    }

    public function eliminarPedido($id) {
        $this->pedidoModel->PedidoID = $id;
        return $this->pedidoModel->delete();
    }

    public function obtenerDetallesPedido($pedidoId) {
        $query = "SELECT dp.*, m.Nombre as NombreMenu FROM DetallePedido dp 
                  JOIN Menu m ON dp.MenuID = m.MenuID 
                  WHERE dp.PedidoID = ?";
        $stmt = $this->pedidoModel->getConnection()->prepare($query);
        $stmt->bindParam(1, $pedidoId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminarDetallesPedido($pedidoId) {
        $query = "DELETE FROM DetallePedido WHERE PedidoID = ?";
        $stmt = $this->pedidoModel->getConnection()->prepare($query);
        $stmt->bindParam(1, $pedidoId);
        return $stmt->execute();
    }
}