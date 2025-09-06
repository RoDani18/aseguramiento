<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Menú</title>
</head>

<body>
    <h1>Editar Menú</h1>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" value="<?= $menu['Nombre'] ?>" required>
        <br>
        <label for="descripcion">Descripción:</label>
        <input type="text" name="descripcion" value="<?= $menu['Descripcion'] ?>">
        <br>
        <label for="precio">Precio:</label>
        <input type="text" name="precio" value="<?= $menu['Precio'] ?>" required>
        <br>
        <label for="disponible">Disponible:</label>
        <input type="checkbox" name="disponible" value="1" <?= $menu['Disponible'] ? 'checked' : '' ?>>
        <br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="index.php?action=listar&entity=menu">Volver a la lista</a>
</body>

</html>