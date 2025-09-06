<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Pedidos</title>
</head>

<body>
    <h1>Lista de Pedidos</h1>
    <a href="index.php?action=crear&entity=pedido">Crear Nuevo Pedido</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Fecha Pedido</th>
            <th>Empleado ID</th>
            <th>Acciones</th>
        </tr>
        <?php while ($pedido = $pedidos->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $pedido['PedidoID'] ?></td>
            <td><?= $pedido['FechaPedido'] ?></td>
            <td><?= $pedido['EmpleadoID'] ?></td>
            <td>
                <a href="index.php?action=editar&entity=pedido&id=<?= $pedido['PedidoID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&entity=pedido&id=<?= $pedido['PedidoID'] ?>"
                    onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>