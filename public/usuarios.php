<?php
// Verificar que solo admins puedan acceder
require_once __DIR__ . '/../src/Middleware/AdminMiddleware.php';
AdminMiddleware::verificarAdmin();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/Service/UsuarioService.php';

// Inicializar conexión a la base de datos y servicio
$database = new Database();
$db = $database->getConnection();
$usuarioService = new UsuarioService($db);

// Variables para mensajes
$mensaje = '';
$tipoMensaje = '';

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Manejar acciones de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $rol = isset($_POST['rol']) ? $_POST['rol'] : 'empleado';
    $activo = isset($_POST['activo']) ? 1 : 0;
    $originalUsername = isset($_POST['original_username']) ? $_POST['original_username'] : '';

    if ($action === 'crear') {
        $resultado = $usuarioService->crearUsuario($username, $password, $email, $rol, $activo);
        $mensaje = $resultado['message'];
        $tipoMensaje = $resultado['success'] ? 'success' : 'error';
        
        if ($resultado['success']) {
            header('Location: usuarios.php');
            exit();
        }
    } elseif ($action === 'editar') {
        $resultado = $usuarioService->actualizarUsuario($originalUsername, $username, $password, $email, $rol, $activo);
        $mensaje = $resultado['message'];
        $tipoMensaje = $resultado['success'] ? 'success' : 'error';
        
        if ($resultado['success']) {
            header('Location: usuarios.php');
            exit();
        }
    }
}

// Manejar eliminación
if ($action === 'eliminar') {
    $username = isset($_GET['id']) ? $_GET['id'] : '';
    $resultado = $usuarioService->eliminarUsuario($username);
    $mensaje = $resultado['message'];
    $tipoMensaje = $resultado['success'] ? 'success' : 'error';
    
    if ($resultado['success']) {
        header('Location: usuarios.php');
        exit();
    }
}

// Manejar cambio de estado
if ($action === 'cambiar_estado') {
    $username = isset($_GET['id']) ? $_GET['id'] : '';
    $activo = isset($_GET['activo']) ? $_GET['activo'] : 0;
    $resultado = $usuarioService->cambiarEstadoUsuario($username, $activo);
    $mensaje = $resultado['message'];
    $tipoMensaje = $resultado['success'] ? 'success' : 'error';
    
    header('Location: usuarios.php');
    exit();
}

// Obtener roles disponibles
$rolesDisponibles = $usuarioService->obtenerRolesDisponibles();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Sistema de Pizzería</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .navbar h1 {
            color: #333;
            font-size: 1.5rem;
        }

        .navbar nav a {
            color: #333;
            text-decoration: none;
            margin: 0 15px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .navbar nav a:hover {
            background: #667eea;
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .page-title {
            color: #333;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 2rem;
        }

        .btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
            transition: transform 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(45deg, #ff6b6b, #ee5a52);
        }

        .btn-success {
            background: linear-gradient(45deg, #51cf66, #40c057);
        }

        .btn-warning {
            background: linear-gradient(45deg, #ffd43b, #fab005);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions a {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            color: white;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .role-admin {
            background: #d1ecf1;
            color: #0c5460;
        }

        .role-empleado {
            background: #d4edda;
            color: #155724;
        }

        .role-gerente {
            background: #fff3cd;
            color: #856404;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <h1><i class="fas fa-users"></i> Gestión de Usuarios</h1>
        <nav>
            <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
            <a href="empleados.php"><i class="fas fa-user-tie"></i> Empleados</a>
            <a href="sucursales.php"><i class="fas fa-building"></i> Sucursales</a>
            <a href="inventario.php"><i class="fas fa-boxes"></i> Inventario</a>
            <a href="menus.php"><i class="fas fa-utensils"></i> Menús</a>
            <a href="pedidos.php"><i class="fas fa-shopping-cart"></i> Pedidos</a>
            <a href="facturas.php"><i class="fas fa-file-invoice"></i> Facturas</a>
            <a href="movimientoinventario.php"><i class="fas fa-exchange-alt"></i> Movimientos</a>
            <a href="horastrabajadas.php"><i class="fas fa-clock"></i> Horas</a>
            <a href="usuarios.php" style="background: #667eea; color: white;"><i class="fas fa-users-cog"></i> Usuarios</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </nav>
    </header>

    <div class="container">
        <?php if (!empty($mensaje)): ?>
            <div class="message <?php echo $tipoMensaje; ?>">
                <i class="fas fa-<?php echo $tipoMensaje === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <?php if ($action === 'listar'): ?>
                <h1 class="page-title"><i class="fas fa-users-cog"></i> Gestión de Usuarios del Sistema</h1>
                
                <div style="margin-bottom: 2rem;">
                    <a href="usuarios.php?action=crear" class="btn">
                        <i class="fas fa-plus"></i> Crear Nuevo Usuario
                    </a>
                </div>

                <?php
                $usuarios = $usuarioService->obtenerTodosLosUsuarios();
                if ($usuarios && $usuarios->rowCount() > 0):
                ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th>Fecha Creación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $usuarios->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['email'] ?? 'No especificado'); ?></td>
                                        <td>
                                            <span class="role-badge role-<?php echo htmlspecialchars($row['rol']); ?>">
                                                <?php echo htmlspecialchars($rolesDisponibles[$row['rol']] ?? $row['rol']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge <?php echo $row['activo'] ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo $row['activo'] ? 'Activo' : 'Inactivo'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_creacion'])); ?></td>
                                        <td class="actions">
                                            <a href="usuarios.php?action=editar&id=<?php echo htmlspecialchars($row['username']); ?>" 
                                               class="btn" style="background: #17a2b8;" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($row['activo']): ?>
                                                <a href="usuarios.php?action=cambiar_estado&id=<?php echo htmlspecialchars($row['username']); ?>&activo=0" 
                                                   class="btn btn-warning" title="Desactivar"
                                                   onclick="return confirm('¿Desactivar este usuario?');">
                                                    <i class="fas fa-user-slash"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="usuarios.php?action=cambiar_estado&id=<?php echo htmlspecialchars($row['username']); ?>&activo=1" 
                                                   class="btn btn-success" title="Activar">
                                                    <i class="fas fa-user-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="usuarios.php?action=eliminar&id=<?php echo htmlspecialchars($row['username']); ?>" 
                                               class="btn btn-danger" title="Eliminar"
                                               onclick="return confirm('¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: #666; margin: 2rem 0;">
                        <i class="fas fa-users"></i> No se encontraron usuarios.
                    </p>
                <?php endif; ?>

            <?php elseif ($action === 'crear' || $action === 'editar'): ?>
                <h1 class="page-title">
                    <i class="fas fa-<?php echo ($action === 'crear') ? 'plus' : 'edit'; ?>"></i>
                    <?php echo ($action === 'crear') ? 'Crear Nuevo Usuario' : 'Editar Usuario'; ?>
                </h1>
                
                <form action="usuarios.php?action=<?php echo htmlspecialchars($action); ?>" method="POST">
                    <?php if ($action === 'editar'): ?>
                        <?php
                        $username = isset($_GET['id']) ? $_GET['id'] : '';
                        $usuario = $usuarioService->obtenerUsuarioPorId($username);
                        if (!$usuario):
                        ?>
                            <div class="message error">
                                <i class="fas fa-exclamation-triangle"></i>
                                Usuario no encontrado.
                            </div>
                            <a href="usuarios.php" class="btn">Volver a la lista</a>
                            <?php exit(); ?>
                        <?php endif; ?>
                        <input type="hidden" name="original_username" value="<?php echo htmlspecialchars($usuario['username']); ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="username"><i class="fas fa-user"></i> Nombre de Usuario *</label>
                        <input type="text" id="username" name="username" 
                               value="<?php echo isset($usuario['username']) ? htmlspecialchars($usuario['username']) : ''; ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Contraseña 
                            <?php echo ($action === 'editar') ? '(dejar vacío para no cambiar)' : '*'; ?>
                        </label>
                        <input type="password" id="password" name="password" 
                               <?php echo ($action === 'crear') ? 'required' : ''; ?>>
                    </div>

                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo isset($usuario['email']) ? htmlspecialchars($usuario['email']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="rol"><i class="fas fa-user-tag"></i> Rol *</label>
                        <select id="rol" name="rol" required>
                            <?php foreach ($rolesDisponibles as $valorRol => $nombreRol): ?>
                                <option value="<?php echo htmlspecialchars($valorRol); ?>"
                                        <?php echo (isset($usuario['rol']) && $usuario['rol'] === $valorRol) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($nombreRol); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="activo" name="activo" 
                                   <?php echo (!isset($usuario['activo']) || $usuario['activo']) ? 'checked' : ''; ?>>
                            <label for="activo"><i class="fas fa-check-circle"></i> Usuario Activo</label>
                        </div>
                    </div>

                    <div style="margin-top: 2rem;">
                        <button type="submit" class="btn">
                            <i class="fas fa-save"></i>
                            <?php echo ($action === 'crear') ? 'Crear Usuario' : 'Actualizar Usuario'; ?>
                        </button>
                        <a href="usuarios.php" class="btn" style="background: #6c757d;">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto-hide messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const messages = document.querySelectorAll('.message');
            messages.forEach(function(message) {
                setTimeout(function() {
                    message.style.opacity = '0';
                    setTimeout(function() {
                        message.remove();
                    }, 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>