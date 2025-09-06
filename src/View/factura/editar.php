<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Factura</title>
</head>

<body>
    <h1>Editar Factura</h1>
    <form method="post">
        <label for="pedido_id">PedidoID:</label>
        <input type="text" name="pedido_id" value="<?= $factura['PedidoID'] ?>" required>
        <br>
        <label for="fecha_factura">Fecha de Factura:</label>
        <input type="datetime-local" name="fecha_factura" value="<?= $factura['FechaFactura'] ?>" required>
        <br>
        <label for="monto_total">Monto Total:</label>
        <input type="text" name="monto_total" value="<?= $factura['MontoTotal'] ?>" required>
        <br>
        <label for="impuestos">Impuestos:</label>
        <input type="text" name="impuestos" value="<?= $factura['Impuestos'] ?>" required>
        <br>
        <label for="metodo_pago">Método de Pago:</label>
        <select name="metodo_pago" required>
            <option value="Efectivo" <?= $factura['MetodoPago'] == 'Efectivo' ? 'selected' : '' ?>>Efectivo</option>
            <option value="Tarjeta" <?= $factura['MetodoPago'] == 'Tarjeta' ? 'selected' : '' ?>>Tarjeta</option>
            <option value="Online" <?= $factura['MetodoPago'] == 'Online' ? 'selected' : '' ?>>Online</option>
        </select>
        <br>
        <label for="sucursal_id">SucursalID:</label>
        <input type="text" name="sucursal_id" value="<?= $factura['SucursalID'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="index.php?action=listar&entity=factura">Volver a la lista</a>
</body>

</html>