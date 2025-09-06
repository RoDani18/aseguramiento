<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Detalles de Pedido</title>
</head>

<body>
    <h1>Lista de Detalles de Pedido</h1>
    <a href="index.php?action=crear&entity=detallepedido">Crear Nuevo Detalle de Pedido</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>PedidoID</th>
            <th>MenuID</th>
            <th>Cantidad</th>
            <th>Precio Unitario</th>
            <th>Acciones</th>
        </tr>
        <?php while ($detalle = $detalles->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $detalle['DetalleID'] ?></td>
            <td><?= $detalle['PedidoID'] ?></td>
            <td><?= $detalle['MenuID'] ?></td>
            <td><?= $detalle['Cantidad'] ?></td>
            <td><?= $detalle['PrecioUnitario'] ?></td>
            <td>
                <a href="index.php?action=editar&entity=detallepedido&id=<?= $detalle['DetalleID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&entity=detallepedido&id=<?= $detalle['DetalleID'] ?>"
                    onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>