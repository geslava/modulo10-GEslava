
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $edad = $_POST["edad"] ?? "";

    // Validar nombre
    if (empty($nombre)) {
        die("Error: El nombre es obligatorio.");
    }

    // Validar correo electrónico
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        die("Error: El correo electrónico no es válido.");
    }

    // Validar edad
    if (filter_var($edad, FILTER_VALIDATE_INT) === false || $edad < 1) {
        die("Error: La edad debe ser un número entero positivo.");
    }

    // Mostrar mensaje de éxito
    echo "<h1>¡Registro exitoso!</h1>";
    echo "<p>Gracias por registrarte al boletín, "
        . htmlspecialchars($nombre) . ".</p>";

    echo "<p>Correo: "
        . htmlspecialchars($correo) . "</p>";

    echo "<p>Edad: "
        . htmlspecialchars($edad) . "</p>";

} else {
    echo "Acceso no permitido. Utiliza el formulario de registro.";
}
