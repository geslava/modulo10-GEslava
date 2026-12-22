<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: boletin.php');
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$edad = $_POST["edad"] ?? "";



// Validar nombre
if (empty($nombre)) {
    $_SESSION['error'] = "El nombre es obligatorio.";
    header('Location: boletin.php');
    exit;
}

// Validar correo electrónico
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "El correo electrónico no es válido.";
    header('Location: boletin.php');
    exit;
}

// Validar edad
if (filter_var($edad, FILTER_VALIDATE_INT) === false || $edad < 1) {
    $_SESSION['error'] = "La edad debe ser un número entero positivo.";
    header('Location: boletin.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>

    <h1>Registro exitoso</h1>

    <ul>
        <li><strong>Email:</strong> <?= htmlspecialchars($correo) ?></li>
        <li><strong>Edad:</strong> <?= htmlspecialchars($edad) ?></li>
        <li><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></li>
    </ul>

    <a href="boletin.php">Volver al formulario</a>

</body>
</html>
