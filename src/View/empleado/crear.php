<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Empleado</title>
</head>

<body>
    <h1>Crear Nuevo Empleado</h1>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required>
        <br>
        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" required>
        <br>
        <label for="correo">Correo:</label>
        <input type="email" name="correo" required>
        <br>
        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" required>
        <br>
        <label for="fechaContratacion">Fecha de Contratación:</label>
        <input type="date" name="fechaContratacion" required>
        <br>
        <label for="posicion">Posición:</label>
        <input type="text" name="posicion" required>
        <br>
        <input type="submit" value="Crear">
    </form>
    <a href="index.php?action=listar">Volver a la lista</a>
</body>

</html>