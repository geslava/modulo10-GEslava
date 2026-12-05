<?php
$opciones = ['options' => ['min_range' => 1, 'max_range' => 1]];
$error = filter_input(INPUT_GET, 'error', FILTER_VALIDATE_INT, $opciones);
$expirada = filter_input(INPUT_GET, 'expirada', FILTER_VALIDATE_INT, $opciones);
$finalizada = filter_input(INPUT_GET, 'finalizada', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        .mensaje-error {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 4px;
        }
        .mensaje-warn {
            color: #000000;
            background-color: #f7eebd;
            border: 1px solid #f8e804;
            padding: 10px;
            border-radius: 4px;
        }        
    </style>
</head>
<body>
    <h1>Login</h1>

    <?php if ($error === 1): ?>
        <p class="mensaje-error">Las credenciales ingresadas son incorrectas</p>
    <?php endif; ?>

    <?php if ($expirada === 1): ?>
        <p class="mensaje-error">
            La sesión ha expirado. Para continuar vuelva a ingresar sus credenciales.
        </p>
    <?php endif; ?>

    <?php if ($finalizada !== null && $finalizada !== false): ?>
        <p class=mensaje-warn>
            La sesión finalizó el <?php echo date('d-m-Y - H:i', $finalizada) ?>
        </p>
    <?php endif; ?>

    <form method="post" action="iniciar-sesion.php">
        <p>
            <label for="usuario">login</label>
            <br>
            <input type="text" id="usuario" name="usuario">
        </p>
        <p>
            <label for="clave">Password</label>
            <br>
            <input type="password" id="clave" name="clave">
        </p>
        <p>
            <button type="submit">Ingresar</button>
        </p>
    </form>
    
</body>
</html>
