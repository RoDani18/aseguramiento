<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Empleado</title>
</head>

<body>
    <h1>Editar Empleado</h1>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" value="<?= $empleado['Nombre'] ?>" required>
        <br>
        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" value="<?= $empleado['Apellido'] ?>" required>
        <br>
        <label for="correo">Correo:</label>
        <input type="email" name="correo" value="<?= $empleado['Correo'] ?>" required>
        <br>
        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" value="<?= $empleado['Telefono'] ?>" required>
        <br>
        <label for="fechaContratacion">Fecha de Contratación:</label>
        <input type="date" name="fechaContratacion" value="<?= $empleado['FechaContratacion'] ?>" required>
        <br>
        <label for="posicion">Posición:</label>
        <input type="text" name="posicion" value="<?= $empleado['Posicion'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="index.php?action=listar">Volver a la lista</a>
</body>

</html>