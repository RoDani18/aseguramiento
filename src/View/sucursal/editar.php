<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Sucursal</title>
</head>

<body>
    <h1>Editar Sucursal</h1>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" value="<?= $sucursal['Nombre'] ?>" required>
        <br>
        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion" value="<?= $sucursal['Direccion'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="index.php?action=listar">Volver a la lista</a>
</body>

</html>