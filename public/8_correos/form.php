<?php
session_start();

$errores = $_SESSION['errores'] ?? [];
unset($_SESSION['errores']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>

<h1>Transformar datos</h1>

<?php if (!empty($errores)): ?>

    <ul style="color:red;">
        <?php foreach ($errores as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>

<form action="procesar.php" method="POST">

    <label>Correo electrónico</label>
    <br>
    <input type="email" name="correo">
    <br><br>

    <label>Clave numérica</label>
    <br>
    <input type="number" name="clave">
    <br><br>

    <button type="submit">Enviar</button>

</form>

</body>
</html>