<?php
require_once __DIR__ . '/../Model/HorasTrabajadas.php';

class HorasTrabajadasService {
    private $horasTrabajadasModel;

    public function __construct($db) {
        $this->horasTrabajadasModel = new HorasTrabajadas($db);
    }

    public function obtenerTodasLasHorasTrabajadas() {
        return $this->horasTrabajadasModel->findAll();
    }

    public function obtenerHorasTrabajadasPorId($id) {
        return $this->horasTrabajadasModel->findById($id);
    }

    public function crearHorasTrabajadas($empleadoID, $fecha, $horasTrabajadas) {
        $this->horasTrabajadasModel->EmpleadoID = $empleadoID;
        $this->horasTrabajadasModel->Fecha = $fecha;
        $this->horasTrabajadasModel->HorasTrabajadas = $horasTrabajadas;
        return $this->horasTrabajadasModel->create();
    }

    public function actualizarHorasTrabajadas($id, $empleadoID, $fecha, $horasTrabajadas) {
        $this->horasTrabajadasModel->RegistroID = $id;
        $this->horasTrabajadasModel->EmpleadoID = $empleadoID;
        $this->horasTrabajadasModel->Fecha = $fecha;
        $this->horasTrabajadasModel->HorasTrabajadas = $horasTrabajadas;
        return $this->horasTrabajadasModel->update();
    }

    public function eliminarHorasTrabajadas($id) {
        $this->horasTrabajadasModel->RegistroID = $id;
        return $this->horasTrabajadasModel->delete();
    }
}