<?php
session_start();

$error = $_SESSION['registro_error'] ?? '';
$exito = $_SESSION['registro_exito'] ?? '';

unset($_SESSION['registro_error'], $_SESSION['registro_exito']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuarios</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .contenedor {
            width: 350px;
            max-width: calc(100% - 40px);
            margin: 60px auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .exito {
            color: green;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h2>Registro de usuarios</h2>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($exito): ?>
        <p class="exito">
            <?= htmlspecialchars($exito, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="registrar-usuario.php" method="POST">

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre"
               maxlength="40" required>

        <label for="apellidos">Apellidos</label>
        <input type="text" id="apellidos" name="apellidos"
               maxlength="40" required>

        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password"
               name="password" required>

        <label for="confirmar_password">
            Confirmar contraseña
        </label>
        <input type="password" id="confirmar_password"
               name="confirmar_password" required>

        <button type="submit">Registrarse</button>

    </form>

    <p>
        ¿Ya tienes una cuenta?
        <a href="login-form.php">Iniciar sesión</a>
    </p>

</div>

</body>
</html>