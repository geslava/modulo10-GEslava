
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validación de CURP y RFC</title>
</head>
<body>

    <h1>Registro de CURP y RFC</h1>

    <form action="RespuestaValidacion.php" method="POST">

        <label>CURP:</label>
        <input type="text" name="curp" maxlength="18" required>

        <br><br>

        <label>RFC:</label>
        <input type="text" name="rfc" maxlength="13" required>

        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>
