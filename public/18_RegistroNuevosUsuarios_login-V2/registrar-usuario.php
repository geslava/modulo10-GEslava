<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro-form.php');
    exit;
}

require_once __DIR__ . '/../../src/conexion_bd.php';

$nombre = trim($_POST['nombre'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmar_password = $_POST['confirmar_password'] ?? '';

// Validar campos obligatorios
if (
    $nombre === '' ||
    $apellidos === '' ||
    $email === '' ||
    $password === '' ||
    $confirmar_password === ''
) {
    $_SESSION['registro_error'] = 'Todos los campos son obligatorios.';
    header('Location: registro-form.php');
    exit;
}

// Validar longitud de nombre y apellidos
if (
    mb_strlen($nombre, 'UTF-8') > 40 ||
    mb_strlen($apellidos, 'UTF-8') > 40
) {
    $_SESSION['registro_error'] = 'Nombre y apellidos deben tener máximo 40 caracteres.';
    header('Location: registro-form.php');
    exit;
}

// Validar correo electrónico
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['registro_error'] = 'El correo electrónico no es válido.';
    header('Location: registro-form.php');
    exit;
}

// Comprobar contraseñas
if ($password !== $confirmar_password) {
    $_SESSION['registro_error'] = 'Las contraseñas no coinciden.';
    header('Location: registro-form.php');
    exit;
}

try {

    $pdo = obtenerConexionBD();

    // Comprobar si el correo ya está registrado
    $stmt = $pdo->prepare(
        "SELECT id_usuario FROM usuario WHERE email = :email"
    );

    $stmt->execute([
        'email' => $email
    ]);

    if ($stmt->fetch()) {
        $_SESSION['registro_error'] = 'El correo ya está registrado.';
        header('Location: registro-form.php');
        exit;
    }

    // Generar hash de contraseña
    $password_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Guardar usuario
    $stmt = $pdo->prepare(
        "INSERT INTO usuario
        (nombre, apellidos, email, passwd)
        VALUES
        (:nombre, :apellidos, :email, :passwd)"
    );

    $stmt->execute([
        'nombre' => $nombre,
        'apellidos' => $apellidos,
        'email' => $email,
        'passwd' => $password_hash
    ]);

    $_SESSION['registro_exito'] =
        'Usuario registrado correctamente. Ya puedes iniciar sesión.';

    header('Location: registro-form.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['registro_error'] =
        'Ocurrió un error al registrar el usuario.';

    header('Location: registro-form.php');
    exit;
}