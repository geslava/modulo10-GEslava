<?php
$parametros = [
    'session.use_cookies',
    'session.use_only_cookies',
    'session.use_strict_mode',
    'session.cookie_httponly',
    'session.cookie_secure',
    'session.cookie_samesite',
    'session.cookie_lifetime',
    'session.cookie_domain',
    'session.cookie_partitioned',
    'session.cookie_path'
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Variables que controlan la cookie de sesión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 600px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h2 {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h2>Variables que controlan la cookie de sesión</h2>

<table>
    <tr>
        <th>Parámetro</th>
        <th>Valor actual</th>
    </tr>

    <?php foreach ($parametros as $parametro): ?>
    <tr>
        <td><?= htmlspecialchars($parametro) ?></td>
        <td><?= var_export(ini_get($parametro), true) ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>