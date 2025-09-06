<?php
require_once __DIR__ . '/../Service/EmpleadoService.php';
require_once __DIR__ . '/../../config/database.php';

class EmpleadoController {
    private $empleadoService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->empleadoService = new EmpleadoService($db);
    }

    public function listar() {
        $empleados = $this->empleadoService->obtenerTodosLosEmpleados();
        require_once __DIR__ . '/../View/empleado/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $correo = $_POST['correo'];
            $telefono = $_POST['telefono'];
            $fechaContratacion = $_POST['fechaContratacion'];
            $posicion = $_POST['posicion'];
            $this->empleadoService->crearEmpleado($nombre, $apellido, $correo, $telefono, $fechaContratacion, $posicion);
            header("Location: index.php?action=listar");
        } else {
            require_once __DIR__ . '/../View/empleado/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $correo = $_POST['correo'];
            $telefono = $_POST['telefono'];
            $fechaContratacion = $_POST['fechaContratacion'];
            $posicion = $_POST['posicion'];
            $this->empleadoService->actualizarEmpleado($id, $nombre, $apellido, $correo, $telefono, $fechaContratacion, $posicion);
            header("Location: index.php?action=listar");
        } else {
            $empleado = $this->empleadoService->obtenerEmpleadoPorId($id);
            require_once __DIR__ . '/../View/empleado/editar.php';
        }
    }

    public function eliminar($id) {
        $this->empleadoService->eliminarEmpleado($id);
        header("Location: index.php?action=listar");
    }
}