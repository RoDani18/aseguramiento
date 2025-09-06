<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Menú</title>
</head>

<body>
    <h1>Crear Nuevo Menú</h1>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required>
        <br>
        <label for="descripcion">Descripción:</label>
        <input type="text" name="descripcion">
        <br>
        <label for="precio">Precio:</label>
        <input type="text" name="precio" required>
        <br>
        <label for="disponible">Disponible:</label>
        <input type="checkbox" name="disponible" value="1">
        <br>
        <input type="submit" value="Crear">
    </form>
    <a href="index.php?action=listar&entity=menu">Volver a la lista</a>
</body>

</html>