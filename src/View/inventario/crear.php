<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agregar Producto al Inventario</title>
</head>

<body>
    <h1>Agregar Producto al Inventario</h1>
    <form method="post">
        <label for="nombreProducto">Nombre Producto:</label>
        <input type="text" name="nombreProducto" required>
        <br>
        <label for="cantidad">Cantidad:</label>
        <input type="text" name="cantidad" required>
        <br>
        <label for="fechaIngreso">Fecha Ingreso:</label>
        <input type="date" name="fechaIngreso" required>
        <br>
        <label for="sucursalID">Sucursal ID:</label>
        <input type="text" name="sucursalID" required>
        <br>
        <input type="submit" value="Guardar">
    </form>
</body>

</html>