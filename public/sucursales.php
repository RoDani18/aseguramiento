<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

// Incluir archivos necesarios
require_once __DIR__ . '/../src/Model/Sucursal.php'; // Ruta corregida
require_once __DIR__ . '/../src/Service/SucursalService.php'; // Ruta corregida
require_once __DIR__ . '/../config/Database.php'; // Ruta corregida

// Inicializar conexión a la base de datos y servicio
$database = new Database();
$db = $database->getConnection();
$sucursalService = new SucursalService($db);

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Manejar acciones de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $direccion = isset($_POST['direccion']) ? $_POST['direccion'] : '';
    $id = isset($_POST['id']) ? $_POST['id'] : 0;

    if ($action === 'crear') {
        $sucursalService->crearSucursal($nombre, $direccion);
        header('Location: sucursales.php');
        exit();
    } elseif ($action === 'editar') {
        $sucursalService->actualizarSucursal($id, $nombre, $direccion);
        header('Location: sucursales.php');
        exit();
    }
}

// Manejar eliminación
if ($action === 'eliminar') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    $sucursalService->eliminarSucursal($id);
    header('Location: sucursales.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaDelight - Gestión de Sucursales</title>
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
        .form-group input {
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
    </style>
</head>
<body>
    <header class="navbar">
        <a href="sucursales.php"><i class="fas fa-store"></i> Gestión de Sucursales</a>
        <a href="empleados.php"><i class="fas fa-users"></i> Empleados</a>
        <a href="inventario.php"><i class="fas fa-box"></i> Inventario</a>
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </header>

    <div class="container">
        <?php if ($action === 'listar'): ?>
            <h1>Lista de Sucursales</h1>
            <a href="sucursales.php?action=crear" class="form-group"><button><i class="fas fa-plus"></i> Agregar Nueva Sucursal</button></a>
            <?php
            $sucursales = $sucursalService->obtenerTodasLasSucursales();
            if ($sucursales && $sucursales->rowCount() > 0):
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $sucursales->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['SucursalID']); ?></td>
                                <td><?php echo htmlspecialchars($row['Nombre']); ?></td>
                                <td><?php echo htmlspecialchars($row['Direccion']); ?></td>
                                <td class="actions">
                                    <a href="sucursales.php?action=editar&id=<?php echo htmlspecialchars($row['SucursalID']); ?>"><i class="fas fa-edit"></i> Editar</a>
                                    <a href="sucursales.php?action=eliminar&id=<?php echo htmlspecialchars($row['SucursalID']); ?>" onclick="return confirm('¿Estás seguro de que deseas eliminar esta sucursal?');"><i class="fas fa-trash"></i> Eliminar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No se encontraron sucursales.</p>
            <?php endif; ?>

        <?php elseif ($action === 'crear' || $action === 'editar'): ?>
            <h1><?php echo ($action === 'crear') ? 'Agregar Nueva Sucursal' : 'Editar Sucursal'; ?></h1>
            <form action="sucursales.php?action=<?php echo htmlspecialchars($action); ?>" method="POST">
                <?php if ($action === 'editar'): ?>
                    <?php
                    $id = isset($_GET['id']) ? $_GET['id'] : 0;
                    $sucursal = $sucursalService->obtenerSucursalPorId($id);

                    if (is_array($sucursal) && isset($sucursal['SucursalID'])):
                    ?>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($sucursal['SucursalID']); ?>">
                <?php else: ?>
                    <p>Sucursal no encontrada.</p>
                <?php endif; ?>
                <?php endif; ?>
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo ($action === 'editar' && isset($sucursal['Nombre'])) ? htmlspecialchars($sucursal['Nombre']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" value="<?php echo ($action === 'editar' && isset($sucursal['Direccion'])) ? htmlspecialchars($sucursal['Direccion']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit"><?php echo ($action === 'crear') ? '<i class="fas fa-plus"></i> Agregar' : '<i class="fas fa-save"></i> Guardar Cambios'; ?></button>
                </div>
            </form>

        <?php else: ?>
            <p>Acción no válida.</p>
        <?php endif; ?>
    </div>
</body>
</html>
