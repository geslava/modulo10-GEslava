<?php

declare(strict_types=1);

session_start();

// Solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

// Comprobar sesión pendiente
if (
    !isset($_SESSION['2fa_pendiente']) ||
    !isset($_SESSION['2fa_inicio'])
) {
    header('Location: login-form.php');
    exit;
}

// Comprobar expiración de cinco minutos
if (time() - $_SESSION['2fa_inicio'] > 300) {
    unset(
        $_SESSION['2fa_pendiente'],
        $_SESSION['2fa_inicio'],
        $_SESSION['2fa_verificado'],
        $_SESSION['2fa_intentos']
    );

    header('Location: login-form.php?expirada=1');
    exit;
}

// Inicializar contador de intentos
$_SESSION['2fa_intentos'] ??= 0;

// Bloquear después de cinco intentos fallidos
if ($_SESSION['2fa_intentos'] >= 5) {
    unset(
        $_SESSION['2fa_pendiente'],
        $_SESSION['2fa_inicio'],
        $_SESSION['2fa_verificado'],
        $_SESSION['2fa_intentos']
    );

    header('Location: login-form.php');
    exit;
}

// Recibir código TOTP
$codigo = trim((string) ($_POST['codigo'] ?? ''));

// Validar formato
if (!preg_match('/^[0-9]{6}$/', $codigo)) {
    $_SESSION['2fa_intentos']++;

    header('Location: verificar-2fa.php');
    exit;
}

// Cargar conexión centralizada
require_once '/var/www/html/src/conexion_bd.php';

try {
    $pdo = obtenerConexionBD();

    // Recuperar secreto cifrado del usuario pendiente
    $stmt = $pdo->prepare("
        SELECT totp_secret
        FROM usuario
        WHERE id_usuario = :id_usuario
    ");

    $stmt->execute([
        ':id_usuario' => $_SESSION['2fa_pendiente']
    ]);

    $registro = $stmt->fetch();

    if (!$registro || empty($registro['totp_secret'])) {
        header('Location: login-form.php');
        exit;
    }

    $totp_cifrado = $registro['totp_secret'];

} catch (Throwable $e) {
    error_log('Error al recuperar secreto TOTP.');

    http_response_code(500);
    exit('Error interno de autenticación.');
}

// Descifrar secreto TOTP con Sodium

$ruta_clave = '/var/lib/modulo10-secrets/totp.key';

// Comprobar acceso a la clave de cifrado
if (!is_readable($ruta_clave)) {
    error_log('No se puede leer la clave de cifrado TOTP.');
    http_response_code(500);
    exit('Error interno de autenticación.');
}

$clave_cifrado = file_get_contents($ruta_clave);

if (
    $clave_cifrado === false ||
    strlen($clave_cifrado) !== SODIUM_CRYPTO_SECRETBOX_KEYBYTES
) {
    error_log('Clave de cifrado TOTP inválida.');
    http_response_code(500);
    exit('Error interno de autenticación.');
}

// Decodificar el valor almacenado en PostgreSQL
$datos = base64_decode($totp_cifrado, true);

if (
    $datos === false ||
    strlen($datos) <
        SODIUM_CRYPTO_SECRETBOX_NONCEBYTES +
        SODIUM_CRYPTO_SECRETBOX_MACBYTES
) {
    error_log('Secreto TOTP cifrado inválido.');
    http_response_code(500);
    exit('Error interno de autenticación.');
}

// Separar nonce y texto cifrado
$nonce = substr(
    $datos,
    0,
    SODIUM_CRYPTO_SECRETBOX_NONCEBYTES
);

$cifrado = substr(
    $datos,
    SODIUM_CRYPTO_SECRETBOX_NONCEBYTES
);

// Descifrar el secreto
$secret = sodium_crypto_secretbox_open(
    $cifrado,
    $nonce,
    $clave_cifrado
);

if ($secret === false) {
    error_log('No se pudo descifrar el secreto TOTP.');
    http_response_code(500);
    exit('Error interno de autenticación.');
}


////////////////////
// Verificar código TOTP:
// Verifica el código con Google2FA.
// Incrementa el contador si el código es incorrecto.
// Cancela la autenticación después de cinco fallos.
// Regenera el identificador de sesión cuando el código es correcto.
// Establece id_usuario y 2fa_verificado.
// Elimina los datos temporales.
// Redirige al dashboard.

require_once '/var/www/html/vendor/autoload.php';

$google2fa = new \PragmaRX\Google2FA\Google2FA();

if (!$google2fa->verifyKey($secret, $codigo)) {

    // Incrementar intentos fallidos
    $_SESSION['2fa_intentos']++;

    // Si alcanza el límite, cancelar autenticación
    if ($_SESSION['2fa_intentos'] >= 5) {
        unset(
            $_SESSION['2fa_pendiente'],
            $_SESSION['2fa_inicio'],
            $_SESSION['2fa_verificado'],
            $_SESSION['2fa_intentos']
        );

        header('Location: login-form.php');
        exit;
    }

    // Permitir otro intento
    header('Location: verificar-2fa.php');
    exit;
}

session_regenerate_id(true);

// Completar autenticación
$_SESSION['id_usuario'] = (int) $_SESSION['2fa_pendiente'];

// El segundo factor se ha verificado correctamente
$_SESSION['2fa_verificado'] = true;

// El usuario ha completado todos los requisitos
$_SESSION['autenticacion_completa'] = true;

// Eliminar datos temporales
unset(
    $_SESSION['2fa_pendiente'],
    $_SESSION['2fa_inicio'],
    $_SESSION['2fa_intentos']
);

// Registrar actividad
$_SESSION['ultima_actividad'] = time();

// Redirigir al dashboard
header('Location: dashboard.php');
exit;
