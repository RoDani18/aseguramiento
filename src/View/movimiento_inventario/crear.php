<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agregar Movimiento de Inventario</title>
</head>

<body>
    <h1>Agregar Movimiento de Inventario</h1>
    <form method="post">
        <label for="inventarioID">Inventario ID:</label>
        <input type="text" name="inventarioID" required>
        <br>
        <label for="tipoMovimiento">Tipo Movimiento:</label>
        <select name="tipoMovimiento" required>
            <option value="Entrada">Entrada</option>
            <option value="Salida">Salida</option>
        </select>
        <br>
        <label for="cantidad">Cantidad:</label>
        <input type="text" name="cantidad" required>
        <br>
        <input type="submit" value="Guardar">
    </form>
</body>

</html>