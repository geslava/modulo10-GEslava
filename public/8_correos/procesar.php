<?php

session_start();

$errores = [];

$correo = filter_input(
    INPUT_POST,
    'correo',
    FILTER_VALIDATE_EMAIL
);

$clave = filter_input(
    INPUT_POST,
    'clave',
    FILTER_VALIDATE_INT
);

if (!$correo) {
    $errores[] = 'El correo es obligatorio y debe ser válido';
}

if ($clave === false || $clave <= 0) {
    $errores[] = 'La clave debe ser un entero positivo';
}

if (!empty($errores)) {

    $_SESSION['errores'] = $errores;

    header('Location: form.php');
    exit;
}

$_SESSION['correo'] = $correo;
$_SESSION['clave'] = $clave;

header('Location: resultado.php');
exit;