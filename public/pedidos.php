<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

// Incluir archivos necesarios
require_once __DIR__ . '/../src/Model/Pedido.php'; // Ruta corregida
require_once __DIR__ . '/../src/Service/PedidoService.php'; // Ruta corregida
require_once __DIR__ . '/../src/Service/DetallePedidoService.php'; // Servicio de detalles
require_once __DIR__ . '/../src/Service/EmpleadoService.php'; // Servicio de empleados
require_once __DIR__ . '/../src/Service/MenuService.php'; // Servicio de menús
require_once __DIR__ . '/../src/Service/SucursalService.php'; // Servicio de sucursales
require_once __DIR__ . '/../config/Database.php'; // Ruta corregida

// Inicializar conexión a la base de datos y servicios
$database = new Database();
$db = $database->getConnection();
$pedidoService = new PedidoService($db);
$detallePedidoService = new DetallePedidoService($db);
$empleadoService = new EmpleadoService($db);
$menuService = new MenuService($db);
$sucursalService = new SucursalService($db);

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Manejar acciones de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empleadoID = isset($_POST['empleado_id']) ? $_POST['empleado_id'] : '';
    $sucursalID = isset($_POST['sucursal_id']) ? $_POST['sucursal_id'] : 0;
    $id = isset($_POST['id']) ? $_POST['id'] : 0;
    $detalles = isset($_POST['detalles']) ? $_POST['detalles'] : []; // Detalles del pedido
    $fechaPedido = date('Y-m-d H:i:s'); // Fecha actual

    if ($action === 'crear') {
        $pedidoID = $pedidoService->crearPedido($fechaPedido, $empleadoID, $sucursalID);
        if ($pedidoID) {
            foreach ($detalles as $detalle) {
                if (!empty($detalle['menu_id']) && !empty($detalle['cantidad']) && !empty($detalle['precio_unitario'])) {
                    $detallePedidoService->crearDetalle($pedidoID, $detalle['menu_id'], $detalle['cantidad'], $detalle['precio_unitario']);
                }
            }
        }
        header('Location: pedidos.php');
        exit();
    } elseif ($action === 'editar') {
        $result = $pedidoService->actualizarPedido($id, $fechaPedido, $empleadoID, $sucursalID);
        if ($result) {
            // Eliminar detalles existentes
            $pedidoService->eliminarDetallesPedido($id);
            // Crear nuevos detalles
            foreach ($detalles as $detalle) {
                if (!empty($detalle['menu_id']) && !empty($detalle['cantidad']) && !empty($detalle['precio_unitario'])) {
                    $detallePedidoService->crearDetalle($id, $detalle['menu_id'], $detalle['cantidad'], $detalle['precio_unitario']);
                }
            }
        }
        header('Location: pedidos.php');
        exit();
    }
}

// Manejar eliminación
if ($action === 'eliminar') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    $pedidoService->eliminarPedido($id);
    header('Location: pedidos.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaDelight - Gestión de Pedidos</title>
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
        .detalle-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .total-section {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
        }
        .total-amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #28a745;
        }
        .readonly-field {
            background-color: #e9ecef;
            cursor: not-allowed;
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
        <a href="pedidos.php"><i class="fas fa-pizza-slice"></i> Gestión de Pedidos</a>
        <a href="empleados.php"><i class="fas fa-users"></i> Empleados</a>
        <a href="sucursales.php"><i class="fas fa-store"></i> Sucursales</a>
        <a href="inventario.php"><i class="fas fa-box"></i> Inventario</a>
        <a href="menus.php"><i class="fas fa-utensils"></i> Menús</a>
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </header>

    <div class="container">
        <?php if ($action === 'listar'): ?>
            <h1>Lista de Pedidos</h1>
            <a href="pedidos.php?action=crear" class="form-group"><button><i class="fas fa-plus"></i> Agregar Nuevo Pedido</button></a>
            <?php
            $pedidos = $pedidoService->obtenerTodosLosPedidos();
            if ($pedidos && $pedidos->rowCount() > 0):
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha de Pedido</th>
                            <th>Empleado</th>
                            <th>Sucursal</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $pedidos->fetch(PDO::FETCH_ASSOC)): ?>
                            <?php 
                            // Obtener información del empleado
                            $empleado = $empleadoService->obtenerEmpleadoPorId($row['EmpleadoID']);
                            $nombreEmpleado = $empleado ? $empleado['Nombre'] . ' ' . $empleado['Apellido'] : 'Empleado no encontrado';
                            
                            // Obtener información de la sucursal
                            $sucursal = $sucursalService->obtenerSucursalPorId($row['SucursalID']);
                            $nombreSucursal = $sucursal ? $sucursal['Nombre'] : 'Sucursal no encontrada';
                            
                            // Calcular total del pedido
                            $detallesPedido = $pedidoService->obtenerDetallesPedido($row['PedidoID']);
                            $total = 0;
                            if ($detallesPedido) {
                                foreach ($detallesPedido as $detalle) {
                                    $total += $detalle['Cantidad'] * $detalle['PrecioUnitario'];
                                }
                            }
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['PedidoID']); ?></td>
                                <td><?php echo htmlspecialchars($row['FechaPedido']); ?></td>
                                <td><?php echo htmlspecialchars($nombreEmpleado); ?></td>
                                <td><?php echo htmlspecialchars($nombreSucursal); ?></td>
                                <td>Q<?php echo number_format($total, 2); ?></td>
                                <td class="actions">
                                    <a href="pedidos.php?action=editar&id=<?php echo htmlspecialchars($row['PedidoID']); ?>"><i class="fas fa-edit"></i> Editar</a>
                                    <a href="facturas.php?action=crear&pedido_id=<?php echo htmlspecialchars($row['PedidoID']); ?>" style="color: #28a745;"><i class="fas fa-file-invoice-dollar"></i> Facturar</a>
                                    <a href="pedidos.php?action=eliminar&id=<?php echo htmlspecialchars($row['PedidoID']); ?>" onclick="return confirm('¿Estás seguro de que deseas eliminar este pedido?');"><i class="fas fa-trash"></i> Eliminar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No se encontraron pedidos.</p>
            <?php endif; ?>

        <?php elseif ($action === 'crear' || $action === 'editar'): ?>
            <h1><?php echo ($action === 'crear') ? 'Agregar Nuevo Pedido' : 'Editar Pedido'; ?></h1>
            
            <?php
            // Obtener información del empleado logueado (simulando que está en la sesión)
            // En un sistema real, obtendrías esto de la sesión del usuario
            $empleadoLogueado = null;
            if (isset($_SESSION['empleado_id'])) {
                $empleadoLogueado = $empleadoService->obtenerEmpleadoPorId($_SESSION['empleado_id']);
            } else {
                // Para demostración, tomar el primer empleado
                $empleados = $empleadoService->obtenerTodosLosEmpleados();
                if ($empleados && $empleados->rowCount() > 0) {
                    $empleadoLogueado = $empleados->fetch(PDO::FETCH_ASSOC);
                }
            }
            
            // Obtener todos los menús disponibles
            $menus = $menuService->obtenerTodosLosMenus();
            ?>
            
            <form action="pedidos.php?action=<?php echo htmlspecialchars($action); ?>" method="POST" id="pedidoForm">
                <?php if ($action === 'editar'): ?>
                    <?php
                    $id = isset($_GET['id']) ? $_GET['id'] : 0;
                    $pedido = $pedidoService->obtenerPedidoPorId($id);

                    if (is_array($pedido) && isset($pedido['PedidoID'])):
                    ?>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($pedido['PedidoID']); ?>">
                    <?php else: ?>
                        <p>Pedido no encontrado.</p>
                    <?php endif; ?>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="empleado_display">Empleado:</label>
                    <input type="text" id="empleado_display" 
                           value="<?php echo $empleadoLogueado ? htmlspecialchars($empleadoLogueado['Nombre'] . ' ' . $empleadoLogueado['Apellido']) : 'No disponible'; ?>" 
                           class="readonly-field" readonly>
                    <input type="hidden" name="empleado_id" 
                           value="<?php echo $empleadoLogueado ? htmlspecialchars($empleadoLogueado['EmpleadoID']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="sucursal_id">Sucursal:</label>
                    <select id="sucursal_id" name="sucursal_id" required>
                        <option value="">Seleccione una sucursal</option>
                        <?php 
                        $sucursalesForm = $sucursalService->obtenerTodasLasSucursales();
                        if ($sucursalesForm && $sucursalesForm->rowCount() > 0): 
                            while ($sucursal = $sucursalesForm->fetch(PDO::FETCH_ASSOC)): 
                                // Para modo edición, obtener la sucursal del pedido actual
                                $selectedSucursal = '';
                                if ($action === 'editar' && isset($pedido['SucursalID'])) {
                                    $selectedSucursal = ($pedido['SucursalID'] == $sucursal['SucursalID']) ? 'selected' : '';
                                } elseif ($empleadoLogueado && isset($empleadoLogueado['SucursalID']) && $empleadoLogueado['SucursalID'] == $sucursal['SucursalID']) {
                                    // Para modo creación, preseleccionar la sucursal del empleado
                                    $selectedSucursal = 'selected';
                                }
                                ?>
                                <option value="<?php echo htmlspecialchars($sucursal['SucursalID']); ?>" <?php echo $selectedSucursal; ?>>
                                    <?php echo htmlspecialchars($sucursal['Nombre']); ?>
                                </option>
                            <?php endwhile; 
                        endif; ?>
                    </select>
                </div>

                <div id="detalles">
                    <h2>Detalles del Pedido</h2>
                    <div id="detalles-container">
                        <?php if ($action === 'editar' && isset($pedido['PedidoID'])): ?>
                            <?php
                            $detallesPedido = $pedidoService->obtenerDetallesPedido($pedido['PedidoID']);
                            if ($detallesPedido):
                                $detalleIndex = 0;
                                foreach ($detallesPedido as $detalle):
                            ?>
                                <div class="detalle-item" data-index="<?php echo $detalleIndex; ?>">
                                    <h4>Producto <?php echo $detalleIndex + 1; ?></h4>
                                    
                                    <div class="form-group">
                                        <label>Menú:</label>
                                        <select name="detalles[<?php echo $detalleIndex; ?>][menu_id]" class="menu-select" data-index="<?php echo $detalleIndex; ?>" required>
                                            <option value="">Seleccione un menú</option>
                                            <?php 
                                            $menusEdit = $menuService->obtenerTodosLosMenus();
                                            if ($menusEdit && $menusEdit->rowCount() > 0): 
                                                while ($menu = $menusEdit->fetch(PDO::FETCH_ASSOC)): ?>
                                                    <option value="<?php echo htmlspecialchars($menu['MenuID']); ?>" 
                                                            data-precio="<?php echo htmlspecialchars($menu['Precio']); ?>"
                                                            <?php echo ($detalle['MenuID'] == $menu['MenuID']) ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($menu['Nombre']); ?> - Q<?php echo number_format($menu['Precio'], 2); ?>
                                                    </option>
                                                <?php endwhile; 
                                            endif; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Cantidad:</label>
                                        <input type="number" name="detalles[<?php echo $detalleIndex; ?>][cantidad]" 
                                               class="cantidad-input" data-index="<?php echo $detalleIndex; ?>" 
                                               value="<?php echo htmlspecialchars($detalle['Cantidad']); ?>" 
                                               min="1" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Precio Unitario:</label>
                                        <input type="number" step="0.01" name="detalles[<?php echo $detalleIndex; ?>][precio_unitario]" 
                                               class="precio-input readonly-field" data-index="<?php echo $detalleIndex; ?>" 
                                               value="<?php echo htmlspecialchars($detalle['PrecioUnitario']); ?>" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Subtotal:</label>
                                        <input type="text" class="subtotal-display readonly-field" data-index="<?php echo $detalleIndex; ?>" 
                                               value="Q<?php echo number_format($detalle['Cantidad'] * $detalle['PrecioUnitario'], 2); ?>" readonly>
                                    </div>
                                    
                                    <button type="button" class="btn-remove-detalle" onclick="removeDetalle(<?php echo $detalleIndex; ?>)">Eliminar Producto</button>
                                </div>
                            <?php 
                                $detalleIndex++;
                                endforeach; 
                            endif; ?>
                        <?php else: ?>
                            <div class="detalle-item" data-index="0">
                                <h4>Producto 1</h4>
                                
                                <div class="form-group">
                                    <label>Menú:</label>
                                    <select name="detalles[0][menu_id]" class="menu-select" data-index="0" required>
                                        <option value="">Seleccione un menú</option>
                                        <?php if ($menus && $menus->rowCount() > 0): 
                                            while ($menu = $menus->fetch(PDO::FETCH_ASSOC)): ?>
                                                <option value="<?php echo htmlspecialchars($menu['MenuID']); ?>" 
                                                        data-precio="<?php echo htmlspecialchars($menu['Precio']); ?>">
                                                    <?php echo htmlspecialchars($menu['Nombre']); ?> - Q<?php echo number_format($menu['Precio'], 2); ?>
                                                </option>
                                            <?php endwhile; 
                                        endif; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Cantidad:</label>
                                    <input type="number" name="detalles[0][cantidad]" class="cantidad-input" 
                                           data-index="0" value="1" min="1" required>
                                </div>

                                <div class="form-group">
                                    <label>Precio Unitario:</label>
                                    <input type="number" step="0.01" name="detalles[0][precio_unitario]" 
                                           class="precio-input readonly-field" data-index="0" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Subtotal:</label>
                                    <input type="text" class="subtotal-display readonly-field" data-index="0" 
                                           value="$0.00" readonly>
                                </div>
                                
                                <button type="button" class="btn-remove-detalle" onclick="removeDetalle(0)">Eliminar Producto</button>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <button type="button" onclick="addDetalle()">Agregar Otro Producto</button>
                </div>

                <div class="total-section">
                    <h3>Total del Pedido</h3>
                    <div class="total-amount" id="total-pedido">$0.00</div>
                </div>

                <div class="form-group">
                    <button type="submit">Guardar Pedido</button>
                </div>
            </form>
            
            <script>
                let detalleCount = <?php echo ($action === 'editar' && isset($detalleIndex)) ? $detalleIndex : 1; ?>;
                
                // Datos de menús para JavaScript
                const menusData = [
                    <?php 
                    $menusJS = $menuService->obtenerTodosLosMenus();
                    if ($menusJS && $menusJS->rowCount() > 0): 
                        $menuArray = [];
                        while ($menu = $menusJS->fetch(PDO::FETCH_ASSOC)): 
                            $menuArray[] = "{id: " . $menu['MenuID'] . ", nombre: '" . addslashes($menu['Nombre']) . "', precio: " . $menu['Precio'] . "}";
                        endwhile;
                        echo implode(', ', $menuArray);
                    endif; ?>
                ];
                
                function updatePrecio(index) {
                    const menuSelect = document.querySelector(`select[data-index="${index}"]`);
                    const precioInput = document.querySelector(`input.precio-input[data-index="${index}"]`);
                    
                    if (menuSelect.value) {
                        const selectedOption = menuSelect.options[menuSelect.selectedIndex];
                        const precio = selectedOption.getAttribute('data-precio');
                        precioInput.value = precio;
                        updateSubtotal(index);
                    } else {
                        precioInput.value = '';
                        updateSubtotal(index);
                    }
                }
                
                function updateSubtotal(index) {
                    const cantidadInput = document.querySelector(`input.cantidad-input[data-index="${index}"]`);
                    const precioInput = document.querySelector(`input.precio-input[data-index="${index}"]`);
                    const subtotalDisplay = document.querySelector(`input.subtotal-display[data-index="${index}"]`);
                    
                    const cantidad = parseFloat(cantidadInput.value) || 0;
                    const precio = parseFloat(precioInput.value) || 0;
                    const subtotal = cantidad * precio;
                    
                    subtotalDisplay.value = '$' + subtotal.toFixed(2);
                    updateTotal();
                }
                
                function updateTotal() {
                    let total = 0;
                    document.querySelectorAll('.subtotal-display').forEach(function(subtotalDisplay) {
                        const value = subtotalDisplay.value.replace('$', '');
                        total += parseFloat(value) || 0;
                    });
                    
                    document.getElementById('total-pedido').textContent = '$' + total.toFixed(2);
                }
                
                function addDetalle() {
                    const container = document.getElementById('detalles-container');
                    const newDetalle = document.createElement('div');
                    newDetalle.className = 'detalle-item';
                    newDetalle.setAttribute('data-index', detalleCount);
                    
                    newDetalle.innerHTML = `
                        <h4>Producto ${detalleCount + 1}</h4>
                        
                        <div class="form-group">
                            <label>Menú:</label>
                            <select name="detalles[${detalleCount}][menu_id]" class="menu-select" data-index="${detalleCount}" required>
                                <option value="">Seleccione un menú</option>
                                ${menusData.map(menu => `<option value="${menu.id}" data-precio="${menu.precio}">${menu.nombre} - Q${menu.precio.toFixed(2)}</option>`).join('')}
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Cantidad:</label>
                            <input type="number" name="detalles[${detalleCount}][cantidad]" class="cantidad-input" 
                                   data-index="${detalleCount}" value="1" min="1" required>
                        </div>

                        <div class="form-group">
                            <label>Precio Unitario:</label>
                            <input type="number" step="0.01" name="detalles[${detalleCount}][precio_unitario]" 
                                   class="precio-input readonly-field" data-index="${detalleCount}" readonly>
                        </div>

                        <div class="form-group">
                            <label>Subtotal:</label>
                            <input type="text" class="subtotal-display readonly-field" data-index="${detalleCount}" 
                                   value="$0.00" readonly>
                        </div>
                        
                        <button type="button" class="btn-remove-detalle" onclick="removeDetalle(${detalleCount})">Eliminar Producto</button>
                    `;
                    
                    container.appendChild(newDetalle);
                    attachEventListeners(detalleCount);
                    detalleCount++;
                }
                
                function removeDetalle(index) {
                    const detalle = document.querySelector(`div[data-index="${index}"]`);
                    if (detalle) {
                        detalle.remove();
                        updateTotal();
                        
                        // Renumerar los productos
                        const detalles = document.querySelectorAll('.detalle-item');
                        detalles.forEach((detalle, i) => {
                            detalle.querySelector('h4').textContent = `Producto ${i + 1}`;
                        });
                    }
                }
                
                function attachEventListeners(index) {
                    const menuSelect = document.querySelector(`select[data-index="${index}"]`);
                    const cantidadInput = document.querySelector(`input.cantidad-input[data-index="${index}"]`);
                    
                    if (menuSelect) {
                        menuSelect.addEventListener('change', function() {
                            updatePrecio(index);
                        });
                    }
                    
                    if (cantidadInput) {
                        cantidadInput.addEventListener('input', function() {
                            updateSubtotal(index);
                        });
                    }
                }
                
                // Inicializar event listeners para elementos existentes
                document.addEventListener('DOMContentLoaded', function() {
                    document.querySelectorAll('.menu-select').forEach(function(select) {
                        const index = select.getAttribute('data-index');
                        attachEventListeners(index);
                        
                        // Si ya hay un valor seleccionado (modo edición), actualizar precio
                        if (select.value) {
                            updatePrecio(index);
                        }
                    });
                    
                    // Calcular total inicial
                    updateTotal();
                });
            </script>
        <?php endif; ?>
    </div>
</body>
</html>
