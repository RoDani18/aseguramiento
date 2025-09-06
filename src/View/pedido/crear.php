<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Pedido</title>
</head>

<body>
    <h1>Crear Nuevo Pedido</h1>
    <form method="post">
        <label for="fechaPedido">Fecha Pedido:</label>
        <input type="datetime-local" name="fechaPedido" required>
        <br>
        <label for="empleadoID">Empleado ID:</label>
        <input type="number" name="empleadoID" required>
        <br>
        <input type="submit" value="Crear">
    </form>
    <a href="index.php?action=listar&entity=pedido">Volver a la lista</a>
</body>

</html>