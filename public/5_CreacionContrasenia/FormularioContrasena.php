
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear contraseña</title>
</head>
<body>

    <h1>Crear contraseña</h1>

    <form action="ValidarContrasena.php" method="POST">

        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>

        <br><br>

        <label>Confirmar contraseña:</label>
        <input type="password" name="confirmacion" required>

        <br><br>

        <button type="submit">Crear contraseña</button>

    </form>

</body>
</html>
