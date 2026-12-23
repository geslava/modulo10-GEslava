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
    header('Location: login-form.php');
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

if ($registro_usuario && password_verify(
        $password_recibido,
        $registro_usuario['passwd']
    )
) {

    #****************
    // Comprobar si el hash necesita actualizarse
    if (password_needs_rehash($registro_usuario['passwd'], PASSWORD_DEFAULT
    )) {

        // Genera un nuevo hash con la contraseña correcta
        $nuevo_hash = password_hash(
            $password_recibido,
            PASSWORD_DEFAULT
        );

        // Actualiza el hash en la base de datos
        $stmt = $pdo->prepare(
            "UPDATE usuario
             SET passwd = :passwd
             WHERE id_usuario = :id_usuario"
        );

        $stmt->execute([
            'passwd' => $nuevo_hash,
            'id_usuario' => $registro_usuario['id_usuario']
        ]);
    }
    #****************

    //Iniciar sesión normalmente
    session_regenerate_id(true);

    $_SESSION['id_usuario'] = $registro_usuario['id_usuario'];
   
    // Guardar la versión actual de la sesión
    $_SESSION['session_version'] =
    (int) $registro_usuario['session_version'];
    
    header('Location: ./dashboard.php');
    exit;
}

$_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $email_recibido;
header('Location: login-form.php');
exit;

?>
