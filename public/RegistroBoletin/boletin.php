
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro al boletín</title>
</head>
<body>

    <h1>Registro al boletín</h1>

    <form action="procesar_boletin.php" method="POST">

        <label>Nombre completo:</label>
        <input type="text" name="nombre" required>

        <br><br>

        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <br><br>

        <label>Edad:</label>
        <input type="number" name="edad" min="1" required>

        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>
