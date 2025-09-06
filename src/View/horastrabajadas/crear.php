<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registrar Horas Trabajadas</title>
</head>

<body>
    <h1>Registrar Horas Trabajadas</h1>
    <form method="post">
        <label for="empleadoID">Empleado ID:</label>
        <input type="text" name="empleadoID" required>
        <br>
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" required>
        <br>
        <label for="horasTrabajadas">Horas Trabajadas:</label>
        <input type="text" name="horasTrabajadas" required>
        <br>
        <input type="submit" value="Guardar">
    </form>
</body>

</html>