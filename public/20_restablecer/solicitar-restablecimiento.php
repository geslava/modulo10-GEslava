<?php

session_start();

$mensaje = $_SESSION['mensaje'] ?? '';

unset($_SESSION['mensaje']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña</title>
</head>
<body>

    <h1>Restablecer contraseña</h1>

    <?php if ($mensaje): ?>

        <p>
            <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php endif; ?>

    <form action="procesar-solicitud.php" method="POST">

        <p>
            <label for="email">Email</label>
            <br>

            <input
                type="email"
                id="email"
                name="email"
                required
            >
        </p>

        <p>
            <button type="submit">
                Restablecer
            </button>
        </p>

    </form>

</body>
</html>