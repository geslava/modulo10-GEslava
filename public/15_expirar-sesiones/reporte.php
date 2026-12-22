<?php
    require_once "verificarInactividad.php";
    verificarSesionActiva();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte</title>
</head>
<body>
    <h1>Reporte</h1>
     <div id="temporizador" role="timer" aria-live="off">
        01:00
    </div>
    <br>
    <a href="./dashboard.php">[Ir al dashboard]</a>
    <script src="temporizador.js"></script>
</body>
</html>