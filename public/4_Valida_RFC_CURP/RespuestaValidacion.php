
<?php

$curp = strtoupper(trim($_POST["curp"] ?? ""));
$rfc  = strtoupper(trim($_POST["rfc"] ?? ""));

// Patron para validar CURP
$patronCURP = "/^[A-Z][AEIOU][A-Z]{2}[0-9]{6}[HM](AS|BC|BS|CC|CL|CM|CS|CH|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z0-9][0-9]$/";

// Patron para validar RFC
$patronRFC = "/^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$/";

$curpValida = preg_match($patronCURP, $curp);
$rfcValido = preg_match($patronRFC, $rfc);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de validación</title>
</head>
<body>

    <?php if ($curpValida && $rfcValido) { ?>

        <h1>¡Registro exitoso!</h1>
        <li><strong>CURP:</strong> <?= htmlspecialchars($curp) ?></li>
        <li><strong>CURP:</strong> <?= htmlspecialchars($rfc) ?></li>
        <p>La CURP y el RFC tienen un formato válido.</p>

    <?php } else { ?>

        <h1>Error en el registro</h1>

        <?php if (!$curpValida) { ?>
            <p>La CURP no tiene un formato válido.</p>
        <?php } ?>

        <?php if (!$rfcValido) { ?>
            <p>El RFC no tiene un formato válido.</p>
        <?php } ?>

    <?php } ?>

    <br>

    <form action="RecibeDatos.php" method="GET">
        <button type="submit">Regresar al formulario</button>
    </form>

</body>
</html>
