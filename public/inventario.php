<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

// Incluir archivos necesarios
require_once __DIR__ . '/../src/Model/Inventario.php'; // Ruta corregida
require_once __DIR__ . '/../src/Service/InventarioService.php'; // Ruta corregida
require_once __DIR__ . '/../config/Database.php'; // Ruta corregida

// Inicializar conexión a la base de datos y servicio
$database = new Database();
$db = $database->getConnection();
$inventarioService = new InventarioService($db);

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Manejar acciones de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreProducto = isset($_POST['nombreProducto']) ? $_POST['nombreProducto'] : '';
    $cantidad = isset($_POST['cantidad']) ? $_POST['cantidad'] : 0;
    $fechaIngreso = isset($_POST['fechaIngreso']) ? $_POST['fechaIngreso'] : '';
    $sucursalID = isset($_POST['sucursalID']) ? $_POST['sucursalID'] : 0;
    $id = isset($_POST['id']) ? $_POST['id'] : 0;

    if ($action === 'crear') {
        $inventarioService->crearInventario($nombreProducto, $cantidad, $fechaIngreso, $sucursalID);
        header('Location: inventario.php');
        exit();
    } elseif ($action === 'editar') {
        $inventarioService->actualizarInventario($id, $nombreProducto, $cantidad, $fechaIngreso, $sucursalID);
        header('Location: inventario.php');
        exit();
    }
}

// Manejar eliminación
if ($action === 'eliminar') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    $inventarioService->eliminarInventario($id);
    header('Location: inventario.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaDelight - Gestión de Inventario</title>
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
        <a href="inventario.php"><i class="fas fa-box"></i> Gestión de Inventario</a>
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </header>

    <div class="container">
        <?php if ($action === 'listar'): ?>
            <h1>Lista de Inventarios</h1>
            <a href="inventario.php?action=crear" class="form-group"><button><i class="fas fa-plus"></i> Agregar Nuevo producto</button></a>
            <?php
            $inventarios = $inventarioService->obtenerTodoElInventario();
            if ($inventarios && $inventarios->rowCount() > 0):
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Producto</th>
                            <th>Cantidad</th>
                            <th>Fecha Ingreso</th>
                            <th>Sucursal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $inventarios->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['InventarioID']); ?></td>
                                <td><?php echo htmlspecialchars($row['NombreProducto']); ?></td>
                                <td><?php echo htmlspecialchars($row['Cantidad']); ?></td>
                                <td><?php echo htmlspecialchars($row['FechaIngreso']); ?></td>
                                <td><?php echo htmlspecialchars($row['SucursalID']); ?></td>
                                <td class="actions">
                                    <a href="inventario.php?action=editar&id=<?php echo htmlspecialchars($row['InventarioID']); ?>"><i class="fas fa-edit"></i> Editar</a>
                                    <a href="inventario.php?action=eliminar&id=<?php echo htmlspecialchars($row['InventarioID']); ?>" onclick="return confirm('¿Estás seguro de que deseas eliminar este inventario?');"><i class="fas fa-trash"></i> Eliminar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No se encontraron inventarios.</p>
            <?php endif; ?>

        <?php elseif ($action === 'crear' || $action === 'editar'): ?>
            <h1><?php echo ($action === 'crear') ? 'Agregar Nuevo producto' : 'Editar Inventario'; ?></h1>
            <form action="inventario.php?action=<?php echo htmlspecialchars($action); ?>" method="POST">
                <?php if ($action === 'editar'): ?>
                    <?php
                    $id = isset($_GET['id']) ? $_GET['id'] : 0;
                    $inventario = $inventarioService->obtenerInventarioPorId($id);

                    if (is_array($inventario) && isset($inventario['InventarioID'])):
                    ?>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($inventario['InventarioID']); ?>">
                <?php else: ?>
                    <p>Inventario no encontrado.</p>
                <?php endif; ?>
                <?php endif; ?>
                <div class="form-group">
                    <label for="nombreProducto">Nombre del Producto:</label>
                    <input type="text" id="nombreProducto" name="nombreProducto" value="<?php echo ($action === 'editar' && isset($inventario['NombreProducto'])) ? htmlspecialchars($inventario['NombreProducto']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="cantidad">Cantidad:</label>
                    <input type="number" id="cantidad" name="cantidad" value="<?php echo ($action === 'editar' && isset($inventario['Cantidad'])) ? htmlspecialchars($inventario['Cantidad']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="fechaIngreso">Fecha de Ingreso:</label>
                    <input type="date" id="fechaIngreso" name="fechaIngreso" value="<?php echo ($action === 'editar' && isset($inventario['FechaIngreso'])) ? htmlspecialchars($inventario['FechaIngreso']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="sucursalID">Sucursal:</label>
                    <input type="number" id="sucursalID" name="sucursalID" value="<?php echo ($action === 'editar' && isset($inventario['SucursalID'])) ? htmlspecialchars($inventario['SucursalID']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit"><?php echo ($action === 'crear') ? 'Agregar Inventario' : 'Actualizar Inventario'; ?></button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
