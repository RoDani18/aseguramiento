<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Factura</title>
</head>

<body>
    <h1>Crear Factura</h1>
    <form method="post">
        <label for="pedido_id">PedidoID:</label>
        <input type="text" name="pedido_id" required>
        <br>
        <label for="fecha_factura">Fecha de Factura:</label>
        <input type="datetime-local" name="fecha_factura" required>
        <br>
        <label for="monto_total">Monto Total:</label>
        <input type="text" name="monto_total" required>
        <br>
        <label for="impuestos">Impuestos:</label>
        <input type="text" name="impuestos" required>
        <br>
        <label for="metodo_pago">Método de Pago:</label>
        <select name="metodo_pago" required>
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta">Tarjeta</option>
            <option value="Online">Online</option>
        </select>
        <br>
        <label for="sucursal_id">SucursalID:</label>
        <input type="text" name="sucursal_id" required>
        <br>
        <input type="submit" value="Crear">
    </form>
    <a href="index.php?action=listar&entity=factura">Volver a la lista</a>
</body>

</html>