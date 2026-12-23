<?php

declare(strict_types=1);
require_once __DIR__ . '/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

session_start();

// Solo permitir solicitudes POST. Recibe el correo mediante POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: solicitar-restablecimiento.php');
    exit;
}

// Mensaje que se mostrará tanto si el correo existe como si no
$mensaje = 'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.';

$email = trim($_POST['email'] ?? '');

//Comprueba que sea válido
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['mensaje'] = 'Introduce un correo electrónico válido.';
    header('Location: solicitar-restablecimiento.php');
    exit;
}

require_once __DIR__ . '/../../src/conexion_bd.php';

try {

    $pdo = obtenerConexionBD();

    // Busca al usuario
    $stmt = $pdo->prepare(
        "SELECT id_usuario, email
         FROM usuario
         WHERE email = :email"
    );

    $stmt->execute([
        'email' => $email
    ]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {

        // Generar un token aleatorio seguro
        $token = bin2hex(random_bytes(32));

        // Calcula su hash SHA-256. Guardar únicamente el hash del token
        $token_hash = hash('sha256', $token);

        // El token tendrá una vigencia de 30 minutos
        $expires_at = date(
            'Y-m-d H:i:s',
            time() + (30 * 60)
        );

        // Guardar el token en PostgreSQL. Guarda el hash y su fecha de expiración.
        $stmt = $pdo->prepare(
            "INSERT INTO restablecimiento_password
             (id_usuario, token_hash, expires_at)
             VALUES
             (:id_usuario, :token_hash, :expires_at)"
        );

        $stmt->execute([
            'id_usuario' => $usuario['id_usuario'],
            'token_hash' => $token_hash,
            'expires_at' => $expires_at
        ]);

        // Preparar el enlace de recuperación
        $enlace = 'http://localhost:8082/public/20_restablecer/reset-password.php?token='
                . urlencode($token);
        
        //**********************/
        // Crear el correo
        $mail = new PHPMailer(true);

        // Configurar SMTP
        $mail->isSMTP();
        $mail->Host = 'mailpit';
        $mail->Port = 1025;
        $mail->SMTPAuth = false;
        $mail->SMTPAutoTLS = false;

        // Configurar mensaje
        $mail->CharSet = 'UTF-8';

        $mail->setFrom(
            'no-reply@modulo10.local',
            'Sistema de recuperación'
        );

        $mail->addAddress($usuario['email']);

        $mail->Subject = 'Restablecer contraseña';

        $mail->Body =
            "Hola,\n\n" .
            "Hemos recibido una solicitud para restablecer tu contraseña.\n\n" .
            "Utiliza el siguiente enlace:\n\n" .
            $enlace . "\n\n" .
            "El enlace caduca en 30 minutos.\n\n" .
            "Si no solicitaste este cambio, ignora este mensaje.";

        // Enviar correo
        $mail->send();
        //***********************/

    }

    $_SESSION['mensaje'] = $mensaje;

} catch (Throwable $e) {

    error_log('Error al procesar recuperación: ' . $e->getMessage());

    $_SESSION['mensaje'] =
        'No se pudo procesar la solicitud en este momento.';
}

// Aplicar Post-Redirect-Get
header('Location: solicitar-restablecimiento.php');
exit;