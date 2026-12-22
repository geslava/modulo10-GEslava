<?php

session_start();

if (
    !isset($_SESSION['correo']) ||
    !isset($_SESSION['clave'])
) {
    header('Location: form.php');
    exit;
}

$correo = strtolower($_SESSION['correo']);

$clave = str_pad(
    $_SESSION['clave'],
    6,
    '0',
    STR_PAD_LEFT
);

unset($_SESSION['correo']);
unset($_SESSION['clave']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<h1>Datos transformados</h1>

<p>
    <strong>Correo:</strong>
    <?= htmlspecialchars($correo) ?>
</p>

<p>
    <strong>Clave:</strong>
    <?= $clave ?>
</p>

<a href="form.php">
    Volver
</a>

</body>
</html>