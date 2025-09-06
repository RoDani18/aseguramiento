<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Horas Trabajadas</title>
</head>

<body>
    <h1>Lista de Horas Trabajadas</h1>
    <a href="index.php?action=crear&entity=horastrabajadas">Registrar Horas</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Empleado ID</th>
            <th>Fecha</th>
            <th>Horas Trabajadas</th>
            <th>Acciones</th>
        </tr>
        <?php while ($registro = $horasTrabajadas->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $registro['RegistroID'] ?></td>
            <td><?= $registro['EmpleadoID'] ?></td>
            <td><?= $registro['Fecha'] ?></td>
            <td><?= $registro['HorasTrabajadas'] ?></td>
            <td>
                <a href="index.php?action=editar&entity=horastrabajadas&id=<?= $registro['RegistroID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&entity=horastrabajadas&id=<?= $registro['RegistroID'] ?>"
                    onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>