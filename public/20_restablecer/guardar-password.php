<?php

declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: solicitar-restablecimiento.php');
    exit;
}

require_once __DIR__ . '/../../src/conexion_bd.php';

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirmar = $_POST['confirmar_password'] ?? '';

function mostrarError(): void
{
    http_response_code(400);
    exit('El enlace es inválido, ha expirado o no se pudo completar la solicitud.');
}

// Valida los datos recibidos
if (
    !is_string($token) ||
    !preg_match('/^[a-f0-9]{64}$/', $token) ||
    !is_string($password) ||
    !is_string($confirmar)
) {
    mostrarError();
}

// Comprueba campos obligatorios
if ($password === '' || $confirmar === '') {
    mostrarError();
}

// Comprueba que las contraseñas coincidan
if ($password !== $confirmar) {
    mostrarError();
}

// Regla mínima de contraseña para este ejercicio
if (strlen($password) < 12) {
    http_response_code(400);
    exit('La contraseña debe tener al menos 12 caracteres.');
}

$token_hash = hash('sha256', $token);

$pdo = null;

try {

    $pdo = obtenerConexionBD();

    // Inicia transacción
    $pdo->beginTransaction();

    // Busca y bloquea el token durante la operación
    $stmt = $pdo->prepare(
        "SELECT id_restablecimiento, id_usuario
         FROM restablecimiento_password
         WHERE token_hash = :token_hash
           AND used_at IS NULL
           AND expires_at > CURRENT_TIMESTAMP
         FOR UPDATE"
    );

    $stmt->execute([
        'token_hash' => $token_hash
    ]);

    $registro = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$registro) {
        $pdo->rollBack();
        mostrarError();
    }

    // Genera el hash de la nueva contraseña
    $nuevo_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Actualiza la contraseña del usuario
    $stmt = $pdo->prepare(
        "UPDATE usuario
         SET passwd = :passwd,
             updated_at = CURRENT_TIMESTAMP,
             session_version = session_version + 1
         WHERE id_usuario = :id_usuario"
    );

    $stmt->execute([
        'passwd' => $nuevo_hash,
        'id_usuario' => $registro['id_usuario']
    ]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException(
            'No se pudo actualizar la contraseña.'
        );
    }

    // Invalida todos los tokens del usuario
    $stmt = $pdo->prepare(
        "UPDATE restablecimiento_password
         SET used_at = CURRENT_TIMESTAMP
         WHERE id_usuario = :id_usuario
           AND used_at IS NULL"
    );

    $stmt->execute([
        'id_usuario' => $registro['id_usuario']
    ]);

    // Confirma los cambios
    $pdo->commit();

    // Redirige a la página de éxito
    header('Location: password-actualizada.php');
    exit;

} catch (Throwable $e) {

    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    exit('No se pudo completar el restablecimiento.');
}