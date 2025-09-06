<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Menús</title>
</head>

<body>
    <h1>Lista de Menús</h1>
    <a href="index.php?action=crear&entity=menu">Crear Nuevo Menú</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Disponible</th>
            <th>Acciones</th>
        </tr>
        <?php while ($menu = $menus->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $menu['MenuID'] ?></td>
            <td><?= $menu['Nombre'] ?></td>
            <td><?= $menu['Descripcion'] ?></td>
            <td><?= $menu['Precio'] ?></td>
            <td><?= $menu['Disponible'] ? 'Sí' : 'No' ?></td>
            <td>
                <a href="index.php?action=editar&entity=menu&id=<?= $menu['MenuID'] ?>">Editar</a>
                <a href="index.php?action=eliminar&entity=menu&id=<?= $menu['MenuID'] ?>"
                    onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>