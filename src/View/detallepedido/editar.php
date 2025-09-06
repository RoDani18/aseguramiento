<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Detalle de Pedido</title>
</head>

<body>
    <h1>Editar Detalle de Pedido</h1>
    <form method="post">
        <label for="pedido_id">PedidoID:</label>
        <input type="text" name="pedido_id" value="<?= $detalle['PedidoID'] ?>" required>
        <br>
        <label for="menu_id">MenuID:</label>
        <input type="text" name="menu_id" value="<?= $detalle['MenuID'] ?>" required>
        <br>
        <label for="cantidad">Cantidad:</label>
        <input type="number" name="cantidad" value="<?= $detalle['Cantidad'] ?>" required>
        <br>
        <label for="precio_unitario">Precio Unitario:</label>
        <input type="text" name="precio_unitario" value="<?= $detalle['PrecioUnitario'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="index.php?action=listar&entity=detallepedido">Volver a la lista</a>
</body>

</html>