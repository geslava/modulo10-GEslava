<?php
session_start();

# Solo se acepta POST; cualquier otro acceso regresa al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$recibido = trim($_POST['contenido'] ?? '');

# Validar presencia de valor
if (empty($recibido)) {
    $_SESSION['error']  = 'El contenido de la nota es obligatorio';
    $_SESSION['previo'] = $recibido;
    header('Location: form.php');
    exit;
}

# Validar longitud de la nota
$longitud = mb_strlen($recibido);
if ($longitud > 1000) {
    $_SESSION['error']  = 'El contenido de la nota debe ser menor o igual a 1000 caracteres';
    $_SESSION['previo'] = $recibido;
    header('Location: form.php');
    exit;
}

# Validar las etiquetas
$contenido = strip_tags($recibido, ['p', 'b', 'br', 'i', 'br', 'ul', 'ol', 'li']);
if ($contenido !== $recibido) {
    $_SESSION['error']  = 'Solo se permiten las etiquetas enlistadas';
    $_SESSION['previo'] = $recibido;
    header('Location: form.php');
    exit;
}

# Guardado en base de datos...
$id_usuario = 1;
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=Notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

try {
    
    $sql = "INSERT INTO nota (id_usuario, contenido)
        VALUES (:id_usuario, :contenido)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':contenido'  => $contenido
    ]);  
    echo $sql;
} catch(PDOException $ex) {
    $_SESSION['error']  = 'Ocurrio un error al intentar guardar la nota: ' . $ex->getMessage();
    $_SESSION['previo'] = $recibido;
    header('Location: form.php');
    exit;
}

$_SESSION['contenido'] = $contenido;
header('Location: resultado.php');
exit;
