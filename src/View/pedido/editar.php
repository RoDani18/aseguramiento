<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Pedido</title>
</head>

<body>
    <h1>Editar Pedido</h1>
    <form method="post">
        <label for="fechaPedido">Fecha Pedido:</label>
        <input type="datetime-local" name="fechaPedido"
            value="<?= date('Y-m-d\TH:i', strtotime($pedido['FechaPedido'])) ?>" required>
        <br>
        <label for="empleadoID">Empleado ID:</label>
        <input type="number" name="empleadoID" value="<?= $pedido['EmpleadoID'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="index.php?action=listar&entity=pedido">Volver a la lista</a>
</body>

</html>