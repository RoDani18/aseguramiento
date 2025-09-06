<?php
require_once __DIR__ . '/../Service/HorasTrabajadasService.php';
require_once __DIR__ . '/../../config/database.php';

class HorasTrabajadasController {
    private $horasTrabajadasService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->horasTrabajadasService = new HorasTrabajadasService($db);
    }

    public function listar() {
        $horasTrabajadas = $this->horasTrabajadasService->obtenerTodasLasHorasTrabajadas();
        require_once __DIR__ . '/../View/horastrabajadas/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $empleadoID = $_POST['empleadoID'];
            $fecha = $_POST['fecha'];
            $horasTrabajadas = $_POST['horasTrabajadas'];
            $this->horasTrabajadasService->crearHorasTrabajadas($empleadoID, $fecha, $horasTrabajadas);
            header("Location: index.php?action=listar&entity=horastrabajadas");
        } else {
            require_once __DIR__ . '/../View/horastrabajadas/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $empleadoID = $_POST['empleadoID'];
            $fecha = $_POST['fecha'];
            $horasTrabajadas = $_POST['horasTrabajadas'];
            $this->horasTrabajadasService->actualizarHorasTrabajadas($id, $empleadoID, $fecha, $horasTrabajadas);
            header("Location: index.php?action=listar&entity=horastrabajadas");
        } else {
            $registro = $this->horasTrabajadasService->obtenerHorasTrabajadasPorId($id);
            require_once __DIR__ . '/../View/horastrabajadas/editar.php';
        }
    }

    public function eliminar($id) {
        $this->horasTrabajadasService->eliminarHorasTrabajadas($id);
        header("Location: index.php?action=listar&entity=horastrabajadas");
    }
}