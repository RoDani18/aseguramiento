<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Facturas</title>
</head>

<body>
    <h1>Lista de Facturas</h1>
    <a href="index.php?action=crear&entity=factura">Crear Nueva Factura</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>PedidoID</th>
            <th>FechaFactura</th>
            <th>Monto Total</th>
            <th>Impuestos</th>
            <th>Método de Pago</th>
            <th>SucursalID</th>
            <th>Acciones</th>
        </tr>
        <?php while ($factura = $facturas->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $factura['FacturaID'] ?></td>
            <td><?= $factura['PedidoID'] ?></td>
            <td><?= $factura['FechaFactura'] ?></td>
            <td><?= $factura['MontoTotal'] ?></td>
            <td><?= $factura['Impuestos'] ?></td>
            <td><?= $factura['MetodoPago'] ?></td>
            <td><?= $factura['SucursalID'] ?></td>
            <td>
                <a href="index.php?action=editar&entity=factura&id=<?= $factura['FacturaID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&entity=factura&id=<?= $factura['FacturaID'] ?>"
                    onclick="return confirm('¿Estás seguro de eliminar esta factura?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php">Volver al menú principal</a>
</body>

</html>