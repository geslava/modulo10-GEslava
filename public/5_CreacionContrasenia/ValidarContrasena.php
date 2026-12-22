
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $contrasena = $_POST["contrasena"] ?? "";
    $confirmacion = $_POST["confirmacion"] ?? "";

    // Patron de validacion de contraseña
    $patron = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9\s])\S{8,24}$/";

    // Validar los requisitos de la contraseña
    if (preg_match($patron, $contrasena)) {

        // Verificar que las contraseñas coincidan
        if ($contrasena === $confirmacion) {

            echo "<h1>¡Contraseña creada exitosamente!</h1>";

        } else {

            echo "<h1>Error</h1>";
            echo "<p>Las contraseñas no coinciden.</p>";

        }

    } else {

        echo "<h1>Contraseña no válida</h1>";
        echo "<p>La contraseña debe cumplir los siguientes requisitos:</p>";

        echo "<ul>";
        echo "<li>Al menos una letra minúscula.</li>";
        echo "<li>Al menos una letra mayúscula.</li>";
        echo "<li>Al menos un número.</li>";
        echo "<li>Al menos un carácter especial.</li>";
        echo "<li>No debe contener espacios ni saltos de línea.</li>";
        echo "<li>Debe tener una longitud de entre 8 y 24 caracteres.</li>";
        echo "</ul>";

    }

} else {

    echo "Debes ingresar desde el formulario.";

}

?>

<br>

<form action="FormularioContrasena.php" method="GET">
    <button type="submit">Regresar al formulario</button>
</form>
