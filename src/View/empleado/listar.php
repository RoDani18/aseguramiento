<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Empleados</title>
</head>

<body>
    <h1>Lista de Empleados</h1>
    <a href="index.php?action=crear">Crear Nuevo Empleado</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Posicion</th>
            <th>Fecha de Contratacion</th>
            <th>Posicion</th>
            <th>Acciones</th>
        </tr>
        <?php while ($empleado = $empleados->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $empleado['EmpleadoID'] ?></td>
            <td><?= $empleado['Nombre'] ?></td>
            <td><?= $empleado['Apellido'] ?></td>
            <td><?= $empleado['Posicion'] ?></td>
            <td><?= $empleado['FechaContratacion'] ?></td>
            <td><?= $empleado['Posicion'] ?></td>
            <td>
                <a href="index.php?action=editar&id=<?= $empleado['EmpleadoID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&id=<?= $empleado['EmpleadoID'] ?>"
                    onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>