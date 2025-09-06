<?php
require_once __DIR__ . '/../Service/MenuService.php';
require_once __DIR__ . '/../../config/database.php';

class MenuController {
    private $menuService;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->menuService = new MenuService($db);
    }

    public function listar() {
        $menus = $this->menuService->obtenerTodosLosMenus();
        require_once __DIR__ . '/../View/menu/listar.php';
    }

    public function crear() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $disponible = isset($_POST['disponible']) ? 1 : 0;
            $this->menuService->crearMenu($nombre, $descripcion, $precio, $disponible);
            header("Location: index.php?action=listar&entity=menu");
        } else {
            require_once __DIR__ . '/../View/menu/crear.php';
        }
    }

    public function editar($id) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $disponible = isset($_POST['disponible']) ? 1 : 0;
            $this->menuService->actualizarMenu($id, $nombre, $descripcion, $precio, $disponible);
            header("Location: index.php?action=listar&entity=menu");
        } else {
            $menu = $this->menuService->obtenerMenuPorId($id);
            require_once __DIR__ . '/../View/menu/editar.php';
        }
    }

    public function eliminar($id) {
        $this->menuService->eliminarMenu($id);
        header("Location: index.php?action=listar&entity=menu");
    }
}