<?php
session_start();

# Cuando no se invoca por POST, regresalo al login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

# Recibe los datos y valida
$email_recibido = filter_input(INPUT_POST, 'usr_email', FILTER_VALIDATE_EMAIL);
$password_recibido = $_POST['usr_password'] ?? '';

if ($email_recibido === false || $email_recibido === null || empty($password_recibido)) {
    $_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $email_recibido;
    header('Location: login-form.php');
    exit;
}

# Establecer la conexión
// Cargar conexión centralizada
require_once '/var/www/html/src/conexion_bd.php';

// Establecer conexión PDO
$pdo = obtenerConexionBD();

# 1: Consulta preparada para buscar SOLAMENTE POR EL LOGIN:
# Completa la consulta
$stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = :email");
$stmt->execute(['email' => $email_recibido]);

$registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

# ToDo: Cambia false por la validación
# 1) Que la consulta haya devuelto datos
# 2) Que la contraseña coincida, con password_verify()
if ($registro_usuario && password_verify(
        $password_recibido,
        $registro_usuario['passwd']
    )
) {
    // Evita reutilizar una sesión anterior
    session_regenerate_id(true);

    // El usuario todavía NO está autenticado completamente
    unset(
        $_SESSION['id_usuario'],
        $_SESSION['2fa_verificado'],
        $_SESSION['2fa_pendiente'],
        $_SESSION['2fa_inicio'],
        $_SESSION['2fa_intentos'],
        $_SESSION['autenticacion_completa']

        );

    // Comprobar si el usuario tiene activado el 2FA
    $totp_activo = $registro_usuario['totp_activo'] === true
        || $registro_usuario['totp_activo'] === 't'
        || $registro_usuario['totp_activo'] === '1'
        || $registro_usuario['totp_activo'] === 1;

    if ($totp_activo) {
        // Crear sesión pendiente de segundo factor
        $_SESSION['2fa_pendiente'] =
            (int) $registro_usuario['id_usuario'];

        $_SESSION['2fa_verificado'] = false;
        $_SESSION['autenticacion_completa'] = false;
        $_SESSION['2fa_inicio'] = time();

        // Solicitar Google Authenticator
        header('Location: verificar-2fa.php');
        exit;

    }
    // Usuario sin 2FA: contraseña correcta
    $_SESSION['id_usuario'] =
        (int) $registro_usuario['id_usuario'];

    $_SESSION['2fa_verificado'] = false;
    $_SESSION['autenticacion_completa'] = true;
    $_SESSION['ultima_actividad'] = time();

    header('Location: dashboard.php');
    exit;
}

// Credenciales incorrectas
$_SESSION['error'] = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $email_recibido;

header('Location: login-form.php');
exit;
?>
