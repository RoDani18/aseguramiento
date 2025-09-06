<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Producto del Inventario</title>
</head>

<body>
    <h1>Editar Producto del Inventario</h1>
    <form method="post">
        <label for="nombreProducto">Nombre Producto:</label>
        <input type="text" name="nombreProducto" value="<?= $inventario['NombreProducto'] ?>" required>
        <br>
        <label for="cantidad">Cantidad:</label>
        <input type="text" name="cantidad" value="<?= $inventario['Cantidad'] ?>" required>
        <br>
        <label for="fechaIngreso">Fecha Ingreso:</label>
        <input type="date" name="fechaIngreso" value="<?= $inventario['FechaIngreso'] ?>" required>
        <br>
        <label for="sucursalID">Sucursal ID:</label>
        <input type="text" name="sucursalID" value="<?= $inventario['SucursalID'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
</body>

</html>