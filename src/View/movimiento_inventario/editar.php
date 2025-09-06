<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Movimiento de Inventario</title>
</head>

<body>
    <h1>Editar Movimiento de Inventario</h1>
    <form method="post">
        <label for="inventarioID">Inventario ID:</label>
        <input type="text" name="inventarioID" value="<?= $movimiento['InventarioID'] ?>" required>
        <br>
        <label for="tipoMovimiento">Tipo Movimiento:</label>
        <select name="tipoMovimiento" required>
            <option value="Entrada" <?= $movimiento['TipoMovimiento'] == 'Entrada' ? 'selected' : '' ?>>Entrada</option>
            <option value="Salida" <?= $movimiento['TipoMovimiento'] == 'Salida' ? 'selected' : '' ?>>Salida</option>
        </select>
        <br>
        <label for="cantidad">Cantidad:</label>
        <input type="text" name="cantidad" value="<?= $movimiento['Cantidad'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
</body>

</html>