<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Sucursales</title>
</head>

<body>
    <h1>Lista de Sucursales</h1>
    <a href="index.php?action=crear">Crear Nueva Sucursal</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = $sucursales->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $row['SucursalID'] ?></td>
            <td><?= $row['Nombre'] ?></td>
            <td><?= $row['Direccion'] ?></td>
            <td>
                <a href="index.php?action=editar&id=<?= $row['SucursalID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&id=<?= $row['SucursalID'] ?>"
                    onclick="return confirm('¿Estás seguro de eliminar esta sucursal?');">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>