<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../src/conexion_bd.php';

// Recibir el token
$token = $_GET['token'] ?? '';

// Comprueba que tenga el formato del token
if (
    !is_string($token) ||
    !preg_match('/^[a-f0-9]{64}$/', $token)
) {
    die('El token proporcionado es inválido.');
}

// Calcular el hash del token recibido
$token_hash = hash('sha256', $token);

try {

    $pdo = obtenerConexionBD();

    // Buscar un token válido
    $stmt = $pdo->prepare(
        "SELECT
            id_restablecimiento,
            id_usuario,
            expires_at,
            used_at
         FROM restablecimiento_password
         WHERE token_hash = :token_hash
           AND used_at IS NULL
           AND expires_at > CURRENT_TIMESTAMP"
    );

    $stmt->execute([
        'token_hash' => $token_hash
    ]);

    $registro = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$registro) {
        die('El token proporcionado es inválido o ha expirado.');
    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    die('No se pudo validar el enlace de recuperación.');
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña</title>
</head>
<body>

    <h1>Restablecer contraseña</h1>

    <form action="guardar-password.php" method="POST">

        <input
            type="hidden"
            name="token"
            value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
        >

        <p>
            <label for="password">
                Nueva contraseña
            </label>
            <br>

            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </p>

        <p>
            <label for="confirmar_password">
                Confirmar contraseña
            </label>
            <br>

            <input
                type="password"
                id="confirmar_password"
                name="confirmar_password"
                required
            >
        </p>

        <p>
            <button type="submit">
                Guardar nueva contraseña
            </button>
        </p>

    </form>

</body>
</html>