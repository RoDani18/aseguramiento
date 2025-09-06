<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Sucursal</title>
</head>

<body>
    <h1>Crear Nueva Sucursal</h1>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required>
        <br>
        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion" required>
        <br>
        <input type="submit" value="Crear">
    </form>
    <a href="index.php?action=listar">Volver a la lista</a>
</body>

</html>