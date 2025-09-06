<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/Service/SesionesTrabajoService.php';

session_start();

// Si hay un empleado logueado, finalizar su sesión
if (isset($_SESSION['empleado_id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $sesionesService = new SesionesTrabajoService($db);
    
    // Finalizar sesión de trabajo automáticamente
    $sesionesService->finalizarSesion($_SESSION['empleado_id']);
}

session_destroy();
header('Location: login.php');
exit();
?>
