<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

require_once __DIR__ . '/../src/Middleware/AdminMiddleware.php';
$esAdmin = AdminMiddleware::esAdmin();

// Incluir archivos necesarios
require_once __DIR__ . '/../src/Model/Empleado.php'; // Ruta corregida
require_once __DIR__ . '/../src/Service/EmpleadoService.php'; // Ruta corregida
require_once __DIR__ . '/../src/Service/SucursalService.php'; // Agregar servicio de sucursales
require_once __DIR__ . '/../config/Database.php'; // Ruta corregida

// Inicializar conexión a la base de datos y servicio
$database = new Database();
$db = $database->getConnection();
$empleadoService = new EmpleadoService($db);
$sucursalService = new SucursalService($db);

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Manejar acciones de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $apellido = isset($_POST['apellido']) ? $_POST['apellido'] : '';
    $posicion = isset($_POST['posicion']) ? $_POST['posicion'] : '';
    $fechaContratacion = isset($_POST['fecha_contratacion']) ? $_POST['fecha_contratacion'] : '';
    $salario = isset($_POST['salario']) ? $_POST['salario'] : '';
    $sucursalID = isset($_POST['sucursalID']) ? $_POST['sucursalID'] : 0;
    $id = isset($_POST['id']) ? $_POST['id'] : 0;

    if ($action === 'crear') {
        if ($empleadoService->crearEmpleado($nombre, $apellido, $posicion, $fechaContratacion, $salario, $sucursalID)) {
            header('Location: empleados.php');
            exit();
        } else {
            echo "Error al agregar empleado.";
        }
    } elseif ($action === 'editar') {
        if ($empleadoService->actualizarEmpleado($id, $nombre, $apellido, $posicion, $fechaContratacion, $salario, $sucursalID)) {
            header('Location: empleados.php');
            exit();
        } else {
            echo "Error al actualizar empleado.";
        }
    }
}

// Manejar eliminación
if ($action === 'eliminar') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    if ($empleadoService->eliminarEmpleado($id)) {
        header('Location: empleados.php');
        exit();
    } else {
        echo "Error al eliminar empleado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaDelight - Gestión de Empleados</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="https://static.vecteezy.com/system/resources/previews/004/854/343/non_2x/melting-pizza-logo-pizzeria-restaurant-with-melting-cheese-logo-icon-template-illustration-vector.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://www.alfaforni.com/wp-content/uploads/2022/10/20220928_142615-scaled.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
        }
        .navbar a:hover {
            background-color: #575757;
            border-radius: 5px;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-group button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #218838;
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
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .actions a {
            color: #007bff;
            text-decoration: none;
            margin-right: 10px;
        }
        .actions a:hover {
            text-decoration: underline;
        }
        .actions .delete {
            color: #dc3545;
        }
        .actions .delete:hover {
            text-decoration: underline;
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
    </style>
</head>
<body>
    <div class="navbar">
        <a href="empleados.php"><i class="fas fa-users"></i> Empleados</a>
        <a href="sucursales.php"><i class="fas fa-store"></i> Sucursales</a>
        <a href="inventario.php"><i class="fas fa-box"></i> Inventario</a>
        <?php if ($esAdmin): ?>
            <a href="usuarios.php"><i class="fas fa-users-cog"></i> Usuarios</a>
        <?php endif; ?>
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </div>
    <div class="container">
        <h1>Gestión de Empleados</h1>

        <!-- Sección de filtros -->
        <div class="filter-section">
            <h3>Filtrar Empleados</h3>
            <form method="GET" action="empleados.php">
                <div class="form-group">
                    <label for="filter_sucursal">Filtrar por Sucursal:</label>
                    <select id="filter_sucursal" name="filter_sucursal" onchange="this.form.submit()">
                        <option value="">Todas las sucursales</option>
                        <?php 
                        $sucursales = $sucursalService->obtenerTodasLasSucursales();
                        $filtroSucursal = isset($_GET['filter_sucursal']) ? $_GET['filter_sucursal'] : '';
                        if ($sucursales && $sucursales->rowCount() > 0): 
                            while ($sucursal = $sucursales->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo htmlspecialchars($sucursal['SucursalID']); ?>" 
                                    <?php echo ($filtroSucursal == $sucursal['SucursalID']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sucursal['Nombre']); ?>
                                </option>
                            <?php endwhile; 
                        endif; ?>
                    </select>
                </div>
            </form>
        </div>

        <?php 
        // Determinar si estamos en modo edición
        $empleadoEditar = null;
        if ($action === 'editar' && isset($_GET['id'])) {
            $empleadoEditar = $empleadoService->obtenerEmpleadoPorId($_GET['id']);
        }
        ?>

        <!-- Formulario para crear o editar empleado -->
        <form action="empleados.php?action=<?php echo ($action === 'editar') ? 'editar' : 'crear'; ?>" method="POST">
            <?php if ($action === 'editar' && $empleadoEditar): ?>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($empleadoEditar['EmpleadoID']); ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo ($empleadoEditar) ? htmlspecialchars($empleadoEditar['Nombre']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" value="<?php echo ($empleadoEditar) ? htmlspecialchars($empleadoEditar['Apellido']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="posicion">Posición:</label>
                <input type="text" id="posicion" name="posicion" value="<?php echo ($empleadoEditar) ? htmlspecialchars($empleadoEditar['Posicion']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="fecha_contratacion">Fecha de Contratación:</label>
                <input type="date" id="fecha_contratacion" name="fecha_contratacion" value="<?php echo ($empleadoEditar) ? htmlspecialchars($empleadoEditar['FechaContratacion']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="salario">Salario:</label>
                <input type="number" id="salario" name="salario" value="<?php echo ($empleadoEditar) ? htmlspecialchars($empleadoEditar['Salario']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="sucursalID">Sucursal:</label>
                <select id="sucursalID" name="sucursalID" required>
                    <option value="">Seleccione una sucursal</option>
                    <?php 
                    $sucursalesForm = $sucursalService->obtenerTodasLasSucursales();
                    if ($sucursalesForm && $sucursalesForm->rowCount() > 0): 
                        while ($sucursal = $sucursalesForm->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?php echo htmlspecialchars($sucursal['SucursalID']); ?>" 
                                <?php echo ($empleadoEditar && $empleadoEditar['SucursalID'] == $sucursal['SucursalID']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sucursal['Nombre']); ?>
                            </option>
                        <?php endwhile; 
                    endif; ?>
                </select>
            </div>
            <div class="form-group">
                <button type="submit"><?php echo ($action === 'editar') ? 'Actualizar' : 'Agregar'; ?></button>
            </div>
        </form>

        <!-- Tabla de empleados -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Posición</th>
                    <th>Fecha de Contratación</th>
                    <th>Salario</th>
                    <th>Sucursal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Aplicar filtro si está seleccionado
                if (!empty($filtroSucursal)) {
                    $empleados = $empleadoService->obtenerEmpleadosPorSucursal($filtroSucursal);
                } else {
                    $empleados = $empleadoService->obtenerTodosLosEmpleados();
                }
                
                if ($empleados && $empleados->rowCount() > 0) {
                    while ($empleado = $empleados->fetch(PDO::FETCH_ASSOC)) {
                        // Obtener el nombre de la sucursal
                        $sucursalEmpleado = $sucursalService->obtenerSucursalPorId($empleado['SucursalID']);
                        $nombreSucursal = $sucursalEmpleado ? $sucursalEmpleado['Nombre'] : 'Sin asignar';
                        
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($empleado['EmpleadoID']) . "</td>";
                        echo "<td>" . htmlspecialchars($empleado['Nombre']) . "</td>";
                        echo "<td>" . htmlspecialchars($empleado['Apellido']) . "</td>";
                        echo "<td>" . htmlspecialchars($empleado['Posicion']) . "</td>";
                        echo "<td>" . htmlspecialchars($empleado['FechaContratacion']) . "</td>";
                        echo "<td>Q" . number_format($empleado['Salario'], 2) . "</td>";
                        echo "<td>" . htmlspecialchars($nombreSucursal) . "</td>";
                        echo "<td class='actions'>
                                <a href='empleados.php?action=editar&id=" . htmlspecialchars($empleado['EmpleadoID']) . "'>Editar</a>
                                <a href='empleados.php?action=eliminar&id=" . htmlspecialchars($empleado['EmpleadoID']) . "' class='delete' onclick=\"return confirm('¿Estás seguro de que deseas eliminar este empleado?');\">Eliminar</a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No se encontraron empleados.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
