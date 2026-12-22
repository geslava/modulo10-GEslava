<?php

session_start();

// Comprobar que existe una autenticación pendiente
if (
    !isset($_SESSION['2fa_pendiente']) ||
    !isset($_SESSION['2fa_inicio'])
) {
    header('Location: login-form.php');
    exit;
}

// Limitar la duración de la verificación a 5 minutos
if (time() - $_SESSION['2fa_inicio'] > 300) {
    unset(
        $_SESSION['2fa_pendiente'],
        $_SESSION['2fa_inicio'],
        $_SESSION['2fa_verificado']
    );

    header('Location: login-form.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación en dos pasos</title>
</head>
<body>

    <h1>Verificación en dos pasos</h1>

    <p>Introduce el código de seis dígitos de Google Authenticator.</p>

    <form action="procesar-2fa.php" method="POST">

        <label for="codigo">Código de verificación:</label>

        <input
            type="text"
            id="codigo"
            name="codigo"
            inputmode="numeric"
            pattern="[0-9]{6}"
            maxlength="6"
            autocomplete="one-time-code"
            required
        >

        <button type="submit">
            Verificar código
        </button>

    </form>

</body>
</html>