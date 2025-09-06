<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

// Incluir archivos necesarios
require_once __DIR__ . '/../src/Model/MovimientoInventario.php';
require_once __DIR__ . '/../src/Service/MovimientoInventarioService.php';
require_once __DIR__ . '/../src/Service/InventarioService.php';
require_once __DIR__ . '/../config/Database.php';

// Inicializar conexión a la base de datos y servicios
$database = new Database();
$db = $database->getConnection();
$movimientoInventarioService = new MovimientoInventarioService($db);
$inventarioService = new InventarioService($db);

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Manejar acciones de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inventarioID = isset($_POST['inventarioID']) ? $_POST['inventarioID'] : 0;
    $fechaMovimiento = isset($_POST['fechaMovimiento']) ? $_POST['fechaMovimiento'] : '';
    $tipoMovimiento = isset($_POST['tipoMovimiento']) ? $_POST['tipoMovimiento'] : '';
    $cantidad = isset($_POST['cantidad']) ? $_POST['cantidad'] : 0;
    $id = isset($_POST['id']) ? $_POST['id'] : 0;

    if ($action === 'crear') {
        $movimientoInventarioService->crearMovimiento($inventarioID, $tipoMovimiento, $cantidad);
        header('Location: movimientoinventario.php');
        exit();
    } elseif ($action === 'editar') {
        $movimientoInventarioService->actualizarMovimiento($id, $inventarioID, $tipoMovimiento, $cantidad);
        header('Location: movimientoinventario.php');
        exit();
    }
}

// Manejar eliminación
if ($action === 'eliminar') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    $movimientoInventarioService->eliminarMovimiento($id);
    header('Location: movimientoinventario.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaDelight - Gestión de Movimientos de Inventario</title>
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
    </style>
</head>
<body>
    <header class="navbar">
        <a href="movimientoinventario.php"><i class="fas fa-exchange-alt"></i> Movimientos de Inventario</a>
        <a href="inventario.php"><i class="fas fa-box"></i> Inventario</a>
        <a href="empleados.php"><i class="fas fa-users"></i> Empleados</a>
        <a href="sucursales.php"><i class="fas fa-store"></i> Sucursales</a>
        <a href="pedidos.php"><i class="fas fa-shopping-cart"></i> Pedidos</a>
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </header>

    <div class="container">
        <?php if ($action === 'listar'): ?>
            <h1><i class="fas fa-exchange-alt"></i> Movimientos de Inventario</h1>
            <p style="color: #666; margin-bottom: 20px;">
                Gestiona las entradas y salidas de productos. Las <strong style="color: #28a745;">entradas</strong> suman al inventario, las <strong style="color: #dc3545;">salidas</strong> restan del inventario.
            </p>
            <a href="movimientoinventario.php?action=crear" class="form-group"><button><i class="fas fa-plus"></i> Agregar Nuevo Movimiento</button></a>
            <?php
            $movimientos = $movimientoInventarioService->obtenerTodosLosMovimientos();
            if ($movimientos && $movimientos->rowCount() > 0):
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Fecha Movimiento</th>
                            <th>Tipo Movimiento</th>
                            <th>Cantidad</th>
                            <th>Impacto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $movimientos->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['MovimientoID']); ?></td>
                                <td><?php echo htmlspecialchars($row['NombreProducto'] ?? 'Producto no encontrado'); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($row['FechaMovimiento']))); ?></td>
                                <td>
                                    <?php 
                                    // Debug temporal - mostrar el valor exacto
                                    $tipoMovimiento = trim(strtolower($row['TipoMovimiento']));
                                    if ($tipoMovimiento === 'entrada'): ?>
                                        <span style="color: #28a745; font-weight: bold;"><i class="fas fa-arrow-up"></i> Entrada</span>
                                    <?php elseif ($tipoMovimiento === 'salida'): ?>
                                        <span style="color: #dc3545; font-weight: bold;"><i class="fas fa-arrow-down"></i> Salida</span>
                                    <?php else: ?>
                                        <span style="color: #ffc107; font-weight: bold;">[<?php echo htmlspecialchars($row['TipoMovimiento']); ?>] - Valor desconocido</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['Cantidad']); ?></td>
                                <td>
                                    <?php if ($tipoMovimiento === 'entrada'): ?>
                                        <span style="color: #28a745; font-weight: bold;">+<?php echo htmlspecialchars($row['Cantidad']); ?></span>
                                    <?php else: ?>
                                        <span style="color: #dc3545; font-weight: bold;">-<?php echo htmlspecialchars($row['Cantidad']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions">
                                    <a href="movimientoinventario.php?action=editar&id=<?php echo htmlspecialchars($row['MovimientoID']); ?>"><i class="fas fa-edit"></i> Editar</a>
                                    <a href="movimientoinventario.php?action=eliminar&id=<?php echo htmlspecialchars($row['MovimientoID']); ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar este movimiento?');"><i class="fas fa-trash"></i> Eliminar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No se encontraron movimientos de inventario.</p>
            <?php endif; ?>

        <?php elseif ($action === 'crear' || $action === 'editar'): ?>
            <?php
            $movimiento = null;
            if ($action === 'editar') {
                $id = isset($_GET['id']) ? $_GET['id'] : 0;
                $movimiento = $movimientoInventarioService->obtenerMovimientoPorId($id);
                if (!$movimiento) {
                    echo '<p>Movimiento no encontrado.</p>';
                    exit();
                }
                $movimiento = $movimiento->fetch(PDO::FETCH_ASSOC);
            }
            ?>
            <h1><?php echo $action === 'crear' ? 'Agregar Nuevo Movimiento' : 'Editar Movimiento'; ?></h1>
            <form action="movimientoinventario.php?action=<?php echo htmlspecialchars($action); ?>" method="post">
                <?php if ($action === 'editar'): ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($movimiento['MovimientoID']); ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label for="inventarioID">Producto:</label>
                    <select id="inventarioID" name="inventarioID" required>
                        <option value="">Seleccione un producto</option>
                        <?php 
                        $inventarios = $inventarioService->obtenerTodoElInventario();
                        if ($inventarios && $inventarios->rowCount() > 0): 
                            while ($inventario = $inventarios->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo htmlspecialchars($inventario['InventarioID']); ?>" 
                                    <?php echo ($action === 'editar' && $movimiento['InventarioID'] == $inventario['InventarioID']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($inventario['NombreProducto']); ?> (Stock: <?php echo htmlspecialchars($inventario['Cantidad']); ?>)
                                </option>
                            <?php endwhile; 
                        endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="fechaMovimiento">Fecha Movimiento:</label>
                    <input type="date" id="fechaMovimiento" name="fechaMovimiento" value="<?php echo htmlspecialchars($action === 'editar' ? $movimiento['FechaMovimiento'] : ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="tipoMovimiento">Tipo Movimiento:</label>
                    <select id="tipoMovimiento" name="tipoMovimiento" required>
                        <option value="entrada" <?php echo htmlspecialchars($action === 'editar' && $movimiento['TipoMovimiento'] === 'entrada' ? 'selected' : ''); ?>>Entrada</option>
                        <option value="salida" <?php echo htmlspecialchars($action === 'editar' && $movimiento['TipoMovimiento'] === 'salida' ? 'selected' : ''); ?>>Salida</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cantidad">Cantidad:</label>
                    <input type="number" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($action === 'editar' ? $movimiento['Cantidad'] : ''); ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit"><?php echo htmlspecialchars($action === 'crear' ? 'Agregar Movimiento' : 'Actualizar Movimiento'); ?></button>
                    <a href="movimientoinventario.php" style="margin-left: 10px; padding: 10px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px;">Cancelar</a>
                </div>
            </form>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const inventarioSelect = document.getElementById('inventarioID');
                const tipoMovimientoSelect = document.getElementById('tipoMovimiento');
                const cantidadInput = document.getElementById('cantidad');

                function validarStock() {
                    if (inventarioSelect.value && tipoMovimientoSelect.value === 'salida' && cantidadInput.value) {
                        const selectedOption = inventarioSelect.options[inventarioSelect.selectedIndex];
                        const stockText = selectedOption.text;
                        const stockMatch = stockText.match(/Stock: (\d+)/);
                        
                        if (stockMatch) {
                            const stockDisponible = parseInt(stockMatch[1]);
                            const cantidadSolicitada = parseInt(cantidadInput.value);
                            
                            if (cantidadSolicitada > stockDisponible) {
                                alert('⚠️ Advertencia: La cantidad solicitada (' + cantidadSolicitada + ') es mayor al stock disponible (' + stockDisponible + ').\n\nEl stock resultante será 0.');
                            }
                        }
                    }
                }

                cantidadInput.addEventListener('blur', validarStock);
                tipoMovimientoSelect.addEventListener('change', validarStock);
                inventarioSelect.addEventListener('change', validarStock);
            });
            </script>

        <?php endif; ?>
    </div>
</body>
</html>
