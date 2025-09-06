<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

// Incluir archivos necesarios
require_once __DIR__ . '/../src/Service/SesionesTrabajoService.php';
require_once __DIR__ . '/../src/Service/EmpleadoService.php';
require_once __DIR__ . '/../config/Database.php';

// Inicializar conexión a la base de datos y servicios
$database = new Database();
$db = $database->getConnection();
$sesionesService = new SesionesTrabajoService($db);
$empleadoService = new EmpleadoService($db);

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Manejar acciones de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empleadoID = isset($_POST['empleado_id']) ? $_POST['empleado_id'] : 0;
    $fechaEntrada = isset($_POST['fecha_entrada']) ? $_POST['fecha_entrada'] : '';
    $fechaSalida = isset($_POST['fecha_salida']) ? $_POST['fecha_salida'] : '';
    $estado = isset($_POST['estado']) ? $_POST['estado'] : 'finalizada';
    $id = isset($_POST['id']) ? $_POST['id'] : 0;

    if ($action === 'crear') {
        // Para crear una nueva sesión manualmente
        $sesionesService->actualizarSesion(null, $empleadoID, $fechaEntrada, $fechaSalida, $estado);
        header('Location: horastrabajadas.php');
        exit();
    } elseif ($action === 'editar') {
        $sesionesService->actualizarSesion($id, $empleadoID, $fechaEntrada, $fechaSalida, $estado);
        header('Location: horastrabajadas.php');
        exit();
    } elseif ($action === 'finalizar_sesion') {
        $sesionesService->finalizarSesion($empleadoID);
        header('Location: horastrabajadas.php');
        exit();
    }
}

// Manejar eliminación
if ($action === 'eliminar') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    $sesionesService->eliminarSesion($id);
    header('Location: horastrabajadas.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaDelight - Control de Horas Trabajadas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="https://static.vecteezy.com/system/resources/previews/004/854/343/non_2x/melting-pizza-logo-pizzeria-restaurant-with-melting-cheese-logo-icon-template-illustration-vector.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url('https://www.alfaforni.com/wp-content/uploads/2022/10/20220928_142615-scaled.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .navbar {
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            font-size: 18px;
        }

        .navbar a:hover {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
        }

        .container {
            width: 95%;
            max-width: 1400px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h1, h2 {
            color: #333;
            margin-top: 0;
            border-bottom: 2px solid #28a745;
            padding-bottom: 10px;
        }

        .filter-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .filter-section h3 {
            margin-top: 0;
            color: #333;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .summary-card h3 {
            margin: 0 0 10px 0;
            font-size: 18px;
            border: none;
            padding: 0;
        }

        .summary-card .number {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }

        .status-active {
            background: linear-gradient(135deg, #17a2b8, #20c997);
        }

        .status-finished {
            background: linear-gradient(135deg, #6c757d, #495057);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            color: #333;
            font-weight: bold;
        }

        td {
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #fff;
        }

        .form-group button, .btn {
            padding: 10px 20px;
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }

        .form-group button:hover, .btn:hover {
            background: #218838;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-info {
            background: #17a2b8;
        }

        .btn-info:hover {
            background: #138496;
        }

        .actions a {
            margin-right: 10px;
            color: #007bff;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 3px;
        }

        .actions a:hover {
            background-color: #f8f9fa;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-warning {
            background-color: #ffc107;
            color: black;
        }

        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <a href="horastrabajadas.php"><i class="fas fa-clock"></i> Control de Horas Trabajadas</a>
        <a href="empleados.php"><i class="fas fa-users"></i> Empleados</a>
        <a href="sucursales.php"><i class="fas fa-store"></i> Sucursales</a>
        <a href="inventario.php"><i class="fas fa-box"></i> Inventario</a>
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </header>

    <div class="container">
        <?php if ($action === 'listar'): ?>
            <h1><i class="fas fa-clock"></i> Control Automático de Horas Trabajadas</h1>
            
            <!-- Sección de filtros -->
            <div class="filter-section">
                <h3>Filtros</h3>
                <form method="GET" action="horastrabajadas.php" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="filter_empleado">Empleado:</label>
                        <select id="filter_empleado" name="filter_empleado">
                            <option value="">Todos los empleados</option>
                            <?php 
                            $empleados = $empleadoService->obtenerTodosLosEmpleados();
                            $filtroEmpleado = isset($_GET['filter_empleado']) ? $_GET['filter_empleado'] : '';
                            if ($empleados && $empleados->rowCount() > 0): 
                                while ($empleado = $empleados->fetch(PDO::FETCH_ASSOC)): ?>
                                    <option value="<?php echo htmlspecialchars($empleado['EmpleadoID']); ?>" 
                                        <?php echo ($filtroEmpleado == $empleado['EmpleadoID']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($empleado['Nombre'] . ' ' . $empleado['Apellido']); ?>
                                    </option>
                                <?php endwhile; 
                            endif; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="filter_fecha_inicio">Fecha Inicio:</label>
                        <input type="date" id="filter_fecha_inicio" name="filter_fecha_inicio" 
                               value="<?php echo isset($_GET['filter_fecha_inicio']) ? $_GET['filter_fecha_inicio'] : ''; ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="filter_fecha_fin">Fecha Fin:</label>
                        <input type="date" id="filter_fecha_fin" name="filter_fecha_fin" 
                               value="<?php echo isset($_GET['filter_fecha_fin']) ? $_GET['filter_fecha_fin'] : ''; ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <button type="submit"><i class="fas fa-filter"></i> Filtrar</button>
                        <a href="horastrabajadas.php" class="btn btn-info"><i class="fas fa-refresh"></i> Limpiar</a>
                    </div>
                </form>
            </div>

            <?php
            // Aplicar filtros
            $filtroEmpleado = isset($_GET['filter_empleado']) ? $_GET['filter_empleado'] : '';
            $filtroFechaInicio = isset($_GET['filter_fecha_inicio']) ? $_GET['filter_fecha_inicio'] : '';
            $filtroFechaFin = isset($_GET['filter_fecha_fin']) ? $_GET['filter_fecha_fin'] : '';

            // Obtener resumen por empleado
            $resumenEmpleados = $sesionesService->obtenerResumenPorEmpleado($filtroFechaInicio, $filtroFechaFin);
            ?>

            <!-- Tarjetas de resumen -->
            <div class="summary-cards">
                <?php if ($resumenEmpleados): ?>
                    <?php foreach ($resumenEmpleados as $resumen): ?>
                        <?php if (!$filtroEmpleado || $resumen['EmpleadoID'] == $filtroEmpleado): ?>
                            <div class="summary-card <?php echo $resumen['SesionesActivas'] > 0 ? 'status-active' : 'status-finished'; ?>">
                                <h3><?php echo htmlspecialchars($resumen['Nombre'] . ' ' . $resumen['Apellido']); ?></h3>
                                <div class="number"><?php echo number_format($resumen['TotalHoras'] ?? 0, 2); ?></div>
                                <p>Horas Trabajadas</p>
                                <small>
                                    <?php echo $resumen['TotalSesiones']; ?> sesiones | 
                                    <?php if ($resumen['SesionesActivas'] > 0): ?>
                                        <span class="badge badge-warning">En línea</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Desconectado</span>
                                    <?php endif; ?>
                                </small>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div style="margin-bottom: 20px;">
                <a href="horastrabajadas.php?action=crear" class="btn"><i class="fas fa-plus"></i> Agregar Sesión Manual</a>
            </div>

            <?php
            // Obtener sesiones según filtros
            if (!empty($filtroEmpleado)) {
                $sesiones = $sesionesService->obtenerSesionesPorEmpleado($filtroEmpleado);
            } else {
                $sesiones = $sesionesService->obtenerTodasLasSesiones();
            }

            if ($sesiones && $sesiones->rowCount() > 0):
            ?>
                <h2>Registro de Sesiones de Trabajo</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Empleado</th>
                            <th>Fecha y Hora Entrada</th>
                            <th>Fecha y Hora Salida</th>
                            <th>Horas Trabajadas</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalHorasGeneral = 0;
                        while ($row = $sesiones->fetch(PDO::FETCH_ASSOC)): 
                            // Aplicar filtro de fechas si está definido
                            if ($filtroFechaInicio && $filtroFechaFin) {
                                $fechaSesion = date('Y-m-d', strtotime($row['FechaEntrada']));
                                if ($fechaSesion < $filtroFechaInicio || $fechaSesion > $filtroFechaFin) {
                                    continue;
                                }
                            }
                            $totalHorasGeneral += $row['HorasTrabajadas'] ?? 0;
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['SesionID']); ?></td>
                                <td><?php echo htmlspecialchars(($row['Nombre'] ?? 'N/A') . ' ' . ($row['Apellido'] ?? '')); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y H:i:s', strtotime($row['FechaEntrada']))); ?></td>
                                <td>
                                    <?php if ($row['FechaSalida']): ?>
                                        <?php echo htmlspecialchars(date('d/m/Y H:i:s', strtotime($row['FechaSalida']))); ?>
                                    <?php else: ?>
                                        <span class="badge badge-warning">En curso</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['HorasTrabajadas']): ?>
                                        <?php echo number_format($row['HorasTrabajadas'], 2); ?> hrs
                                    <?php else: ?>
                                        <span class="badge badge-warning">Activa</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['Estado'] == 'activa'): ?>
                                        <span class="badge badge-warning">Activa</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Finalizada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions">
                                    <?php if ($row['Estado'] == 'activa'): ?>
                                        <a href="horastrabajadas.php?action=finalizar_sesion&empleado_id=<?php echo htmlspecialchars($row['EmpleadoID']); ?>" 
                                           class="btn btn-danger" onclick="return confirm('¿Finalizar esta sesión de trabajo?');">
                                           <i class="fas fa-stop"></i> Finalizar
                                        </a>
                                    <?php endif; ?>
                                    <a href="horastrabajadas.php?action=editar&id=<?php echo htmlspecialchars($row['SesionID']); ?>">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="horastrabajadas.php?action=eliminar&id=<?php echo htmlspecialchars($row['SesionID']); ?>" 
                                       onclick="return confirm('¿Estás seguro de que deseas eliminar este registro?');">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <tr class="total-row">
                            <td colspan="4" class="text-center"><strong>TOTAL HORAS MOSTRADAS</strong></td>
                            <td><strong><?php echo number_format($totalHorasGeneral, 2); ?> hrs</strong></td>
                            <td colspan="2"></td>
                        </tr>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center">No se encontraron registros de sesiones de trabajo.</p>
            <?php endif; ?>

        <?php elseif ($action === 'crear' || $action === 'editar'): ?>
            <h1><?php echo $action === 'crear' ? 'Agregar Nueva Sesión' : 'Editar Sesión de Trabajo'; ?></h1>
            <?php
            $sesion = null;
            if ($action === 'editar') {
                $id = isset($_GET['id']) ? $_GET['id'] : 0;
                $sesion = $sesionesService->obtenerSesionPorId($id);
                if (!$sesion) {
                    echo '<p>Sesión no encontrada.</p>';
                    exit();
                }
            }
            ?>
            <form action="horastrabajadas.php?action=<?php echo $action; ?>" method="post">
                <input type="hidden" name="id" value="<?php echo $action === 'editar' ? htmlspecialchars($sesion['SesionID']) : ''; ?>">
                
                <div class="form-group">
                    <label for="empleado_id">Empleado:</label>
                    <select id="empleado_id" name="empleado_id" required>
                        <option value="">Seleccione un empleado</option>
                        <?php 
                        $empleadosForm = $empleadoService->obtenerTodosLosEmpleados();
                        if ($empleadosForm && $empleadosForm->rowCount() > 0): 
                            while ($empleado = $empleadosForm->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo htmlspecialchars($empleado['EmpleadoID']); ?>" 
                                    <?php echo ($action === 'editar' && $sesion['EmpleadoID'] == $empleado['EmpleadoID']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($empleado['Nombre'] . ' ' . $empleado['Apellido']); ?>
                                </option>
                            <?php endwhile; 
                        endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha_entrada">Fecha y Hora de Entrada:</label>
                    <input type="datetime-local" id="fecha_entrada" name="fecha_entrada" 
                           value="<?php echo $action === 'editar' ? date('Y-m-d\TH:i', strtotime($sesion['FechaEntrada'])) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="fecha_salida">Fecha y Hora de Salida:</label>
                    <input type="datetime-local" id="fecha_salida" name="fecha_salida" 
                           value="<?php echo ($action === 'editar' && $sesion['FechaSalida']) ? date('Y-m-d\TH:i', strtotime($sesion['FechaSalida'])) : ''; ?>">
                    <small>Dejar vacío si la sesión está activa</small>
                </div>

                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <select id="estado" name="estado" required>
                        <option value="activa" <?php echo ($action === 'editar' && $sesion['Estado'] == 'activa') ? 'selected' : ''; ?>>Activa</option>
                        <option value="finalizada" <?php echo ($action === 'editar' && $sesion['Estado'] == 'finalizada') ? 'selected' : ''; ?>>Finalizada</option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit">
                        <i class="fas fa-save"></i> 
                        <?php echo $action === 'crear' ? 'Crear Sesión' : 'Actualizar Sesión'; ?>
                    </button>
                    <a href="horastrabajadas.php" class="btn btn-info">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </form>

        <?php else: ?>
            <p>Acción no válida.</p>
        <?php endif; ?>
    </div>
</body>
</html>
