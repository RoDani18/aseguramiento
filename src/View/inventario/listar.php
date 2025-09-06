<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Inventario</title>
</head>

<body>
    <h1>Lista de Inventario</h1>
    <a href="index.php?action=crear&entity=inventario">Agregar Producto al Inventario</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre Producto</th>
            <th>Cantidad</th>
            <th>Fecha Ingreso</th>
            <th>Sucursal ID</th>
            <th>Acciones</th>
        </tr>
        <?php while ($item = $inventario->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $item['InventarioID'] ?></td>
            <td><?= $item['NombreProducto'] ?></td>
            <td><?= $item['Cantidad'] ?></td>
            <td><?= $item['FechaIngreso'] ?></td>
            <td><?= $item['SucursalID'] ?></td>
            <td>
                <a href="index.php?action=editar&entity=inventario&id=<?= $item['InventarioID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&entity=inventario&id=<?= $item['InventarioID'] ?>"
                    onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>