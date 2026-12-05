<?php

$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana(123)@noexiste.mail.com.mx',
    'pedro@mail.com.mx',
    'victoria@mail.com.mx',
    '@mail.com.mx',
    "felix_jk@mail.com.mx\n",
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx,'
];

function limpiarCorreo($correo)
{
    // Eliminar espacios al inicio y final
    $correo = trim($correo);

    // Eliminar saltos de línea y tabulaciones
    $correo = str_replace(["\n", "\r", "\t"], '', $correo);

    // Eliminar espacios internos
    $correo = str_replace(' ', '', $correo);

    // Eliminar comas finales
    $correo = rtrim($correo, ',');

    // Eliminar paréntesis
    $correo = str_replace(['(', ')'], '', $correo);

    return $correo;
}

$procesados = [];

foreach ($correos as $original) {

    $limpio = limpiarCorreo($original);

    $esValido = filter_var($limpio, FILTER_VALIDATE_EMAIL);

    if (!$esValido) {
        $validado = '';
        $estatus = 'INVÁLIDO';
    } else {
        $validado = $limpio;
        $estatus = ($original === $limpio) ? 'OK' : 'REVISAR';
    }

    $procesados[] = [
        'original' => $original,
        'limpio'   => $limpio,
        'valido'   => $validado,
        'estatus'  => $estatus
    ];
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Limpiar correos</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th {
            background-color: #f2f2f2;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        .ok {
            color: green;
            font-weight: bold;
        }

        .revisar {
            color: orange;
            font-weight: bold;
        }

        .invalido {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>Limpiar correos</h1>

<table>
    <thead>
        <tr>
            <th>Original</th>
            <th>Limpio</th>
            <th>Validado</th>
            <th>Estatus</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($procesados as $r): ?>

        <tr>
            <td><?php echo htmlspecialchars($r['original']); ?></td>

            <td><?php echo htmlspecialchars($r['limpio']); ?></td>

            <td><?php echo htmlspecialchars($r['valido']); ?></td>

            <td class="<?php
                echo strtolower(
                    str_replace('Á', 'a', $r['estatus'])
                ) === 'ok'
                    ? 'ok'
                    : (
                        $r['estatus'] === 'REVISAR'
                        ? 'revisar'
                        : 'invalido'
                    );
            ?>">
                <?php echo $r['estatus']; ?>
            </td>
        </tr>

    <?php endforeach; ?>

    </tbody>
</table>

</body>
</html>