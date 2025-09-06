<?php
require_once __DIR__ . '/../Model/MovimientoInventario.php';
require_once __DIR__ . '/../Model/Inventario.php';

class MovimientoInventarioService {
    private $movimientoInventarioModel;
    private $inventarioModel;

    public function __construct($db) {
        $this->movimientoInventarioModel = new MovimientoInventario($db);
        $this->inventarioModel = new Inventario($db);
    }

    public function obtenerTodosLosMovimientos() {
        return $this->movimientoInventarioModel->findAllWithProductNames();
    }

    public function obtenerMovimientoPorId($id) {
        return $this->movimientoInventarioModel->findById($id);
    }

    public function crearMovimiento($inventarioID, $tipoMovimiento, $cantidad) {
        // Crear el movimiento
        $this->movimientoInventarioModel->InventarioID = $inventarioID;
        $this->movimientoInventarioModel->TipoMovimiento = $tipoMovimiento;
        $this->movimientoInventarioModel->Cantidad = $cantidad;
        $movimientoCreado = $this->movimientoInventarioModel->create();
        
        if ($movimientoCreado) {
            // Actualizar el inventario según el tipo de movimiento
            $this->actualizarCantidadInventario($inventarioID, $tipoMovimiento, $cantidad);
        }
        
        return $movimientoCreado;
    }

    public function actualizarMovimiento($id, $inventarioID, $tipoMovimiento, $cantidad) {
        // Obtener el movimiento anterior para revertir el cambio
        $movimientoAnterior = $this->movimientoInventarioModel->findById($id);
        if ($movimientoAnterior) {
            $movimientoData = $movimientoAnterior->fetch(PDO::FETCH_ASSOC);
            // Revertir el movimiento anterior
            $tipoAnterior = $movimientoData['TipoMovimiento'];
            $cantidadAnterior = $movimientoData['Cantidad'];
            $inventarioAnterior = $movimientoData['InventarioID'];
            
            // Revertir: si era entrada, restar; si era salida, sumar
            $tipoRevertir = ($tipoAnterior === 'entrada') ? 'salida' : 'entrada';
            $this->actualizarCantidadInventario($inventarioAnterior, $tipoRevertir, $cantidadAnterior);
        }
        
        // Actualizar el movimiento
        $this->movimientoInventarioModel->MovimientoID = $id;
        $this->movimientoInventarioModel->InventarioID = $inventarioID;
        $this->movimientoInventarioModel->TipoMovimiento = $tipoMovimiento;
        $this->movimientoInventarioModel->Cantidad = $cantidad;
        $movimientoActualizado = $this->movimientoInventarioModel->update();
        
        if ($movimientoActualizado) {
            // Aplicar el nuevo movimiento
            $this->actualizarCantidadInventario($inventarioID, $tipoMovimiento, $cantidad);
        }
        
        return $movimientoActualizado;
    }

    private function actualizarCantidadInventario($inventarioID, $tipoMovimiento, $cantidad) {
        // Obtener el inventario actual
        $inventario = $this->inventarioModel->findById($inventarioID);
        if ($inventario) {
            $cantidadActual = $inventario['Cantidad'];
            
            // Calcular nueva cantidad según el tipo de movimiento
            if ($tipoMovimiento === 'entrada') {
                $nuevaCantidad = $cantidadActual + $cantidad;
            } else { // salida
                $nuevaCantidad = $cantidadActual - $cantidad;
                // Evitar cantidades negativas
                if ($nuevaCantidad < 0) {
                    $nuevaCantidad = 0;
                }
            }
            
            // Actualizar el inventario
            $this->inventarioModel->InventarioID = $inventarioID;
            $this->inventarioModel->NombreProducto = $inventario['NombreProducto'];
            $this->inventarioModel->Cantidad = $nuevaCantidad;
            $this->inventarioModel->FechaIngreso = $inventario['FechaIngreso'];
            $this->inventarioModel->SucursalID = $inventario['SucursalID'];
            $this->inventarioModel->update();
        }
    }

    public function obtenerInventarioDisponible() {
        return $this->inventarioModel->findAll();
    }

    public function eliminarMovimiento($id) {
        // Obtener el movimiento antes de eliminarlo para revertir el inventario
        $movimientoResult = $this->movimientoInventarioModel->findById($id);
        if ($movimientoResult) {
            $movimiento = $movimientoResult->fetch(PDO::FETCH_ASSOC);
            
            // Revertir el movimiento: si era entrada, restar; si era salida, sumar
            $tipoRevertir = ($movimiento['TipoMovimiento'] === 'entrada') ? 'salida' : 'entrada';
            $this->actualizarCantidadInventario($movimiento['InventarioID'], $tipoRevertir, $movimiento['Cantidad']);
        }
        
        $this->movimientoInventarioModel->MovimientoID = $id;
        return $this->movimientoInventarioModel->delete();
    }
}