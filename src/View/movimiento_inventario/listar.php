<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Movimientos de Inventario</title>
</head>

<body>
    <h1>Lista de Movimientos de Inventario</h1>
    <a href="index.php?action=crear&entity=movimientoinventario">Agregar Movimiento</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Inventario ID</th>
            <th>Fecha Movimiento</th>
            <th>Tipo Movimiento</th>
            <th>Cantidad</th>
            <th>Acciones</th>
        </tr>
        <?php while ($item = $movimientos->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $item['MovimientoID'] ?></td>
            <td><?= $item['InventarioID'] ?></td>
            <td><?= $item['FechaMovimiento'] ?></td>
            <td><?= $item['TipoMovimiento'] ?></td>
            <td><?= $item['Cantidad'] ?></td>
            <td>
                <a href="index.php?action=editar&entity=movimientoinventario&id=<?= $item['MovimientoID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&entity=movimientoinventario&id=<?= $item['MovimientoID'] ?>"
                    onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>