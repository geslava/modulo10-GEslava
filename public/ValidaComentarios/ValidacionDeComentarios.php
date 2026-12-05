<?php

$error = '';
$comentario = '';

$etiquetasPermitidas = ['b', 'i', 'p', 'br', 'ul', 'ol', 'li'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $comentario = trim($_POST['comentario']);

    // Validar campo vacío
    if (empty($comentario)) {

        $error = 'El comentario es obligatorio';

    } else {

        // Buscar todas las etiquetas HTML presentes
        preg_match_all('/<\/?([a-zA-Z0-9]+)(?:\s+[^>]*)?>/', $comentario, $matches);

        $etiquetaNoPermitida = false;

        foreach ($matches[1] as $tag) {

            if (!in_array(strtolower($tag), $etiquetasPermitidas)) {
                $etiquetaNoPermitida = true;
                break;
            }
        }

        if ($etiquetaNoPermitida) {

            $error = 'Solo se permiten las etiquetas enlistadas';

        } else {

            ?>
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <title>Gracias por tu comentario</title>

                <style>
                    body{
                        font-family: Arial, sans-serif;
                        width:700px;
                        margin:30px auto;
                    }
                </style>

            </head>
            <body>

                <h1>Gracias por tu comentario</h1>

                <?php echo $comentario; ?>

                <br><br>

                <a href="<?php echo $_SERVER['PHP_SELF']; ?>">
                    Regresar al formulario
                </a>

            </body>
            </html>
            <?php

            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comentarios</title>

<style>

body{
    font-family: Arial, sans-serif;
    width:700px;
    margin:30px auto;
}

textarea{
    width:100%;
    height:150px;
}

.error{
    color:red;
    font-weight:bold;
}

</style>

</head>
<body>

<h1>Comentarios</h1>

<form method="POST">

    <label>Ingresa un comentario:</label>

    <br><br>

    <textarea name="comentario"><?php echo htmlspecialchars($comentario); ?></textarea>

    <?php if(!empty($error)): ?>

        <p class="error">
            <?php echo $error; ?>
        </p>

    <?php endif; ?>

    <p>
        Se permiten las siguientes etiquetas:
        &lt;b&gt;&lt;i&gt;&lt;p&gt;&lt;br&gt;&lt;ul&gt;&lt;ol&gt;&lt;li&gt;
    </p>

    <button type="submit">Enviar</button>

</form>

</body>
</html>