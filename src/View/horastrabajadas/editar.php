<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Registro de Horas Trabajadas</title>
</head>

<body>
    <h1>Editar Registro de Horas Trabajadas</h1>
    <form method="post">
        <label for="empleadoID">Empleado ID:</label>
        <input type="text" name="empleadoID" value="<?= $registro['EmpleadoID'] ?>" required>
        <br>
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" value="<?= $registro['Fecha'] ?>" required>
        <br>
        <label for="horasTrabajadas">Horas Trabajadas:</label>
        <input type="text" name="horasTrabajadas" value="<?= $registro['HorasTrabajadas'] ?>" required>
        <br>
        <input type="submit" value="Actualizar">
    </form>
</body>

</html>