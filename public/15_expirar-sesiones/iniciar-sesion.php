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

if ($email_recibido === false || empty($password_recibido)) {
    $_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $email_recibido;
    header('Location: ./dashboard.php');
    exit;
}

# ToDo: Aqui realiza la validacion de credenciales contra la base de datos
# Primero la consulta de la cuenta por el email
# Segundo, verificar la contraseña con password_verify()

# Establecer la conexión
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=Notas';

require_once __DIR__ . '/../../src/conexion_bd.php';
$pdo = obtenerConexionBD();

# 1: Consulta preparada para buscar SOLAMENTE POR EL LOGIN:
# Completa la consulta
$stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = :email");
$stmt->execute(['email' => $email_recibido]);

$registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

# ToDo: Cambia false por la validación
# 1) Que la consulta haya devuelto datos
# 2) Que la contraseña coincida, con password_verify()
if ($registro_usuario &&
    password_verify(
        $password_recibido,
        $registro_usuario['passwd']
    )
) {
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $registro_usuario['id_usuario'];
    $_SESSION['autenticado'] = true;

     // Eliminar valores de sesiones anteriores
    unset($_SESSION['ultima_actividad']);

    // Establecer la duración de la sesión: 60 segundos
    $_SESSION['fin_sesion'] = time() + 60;

    header('Location: ./dashboard.php');
    exit;
}

$_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $email_recibido;
header('./dashboard: .php');
exit;

?>
