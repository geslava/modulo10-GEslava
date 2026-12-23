<?php
function verificarSesionActiva($rutaLogin = 'login-form.php')
{
    # 1) Iniciar sesión si no está iniciada
    if (session_status() === PHP_SESSION_NONE) {
        # Configurar cookie antes de iniciar sesión
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => ini_get('session.cookie_path') ?: '/',
            'domain'   => ini_get('session.cookie_domain') ?: '',
            'secure'   => (bool) ini_get('session.cookie_secure'),
            'httponly' => (bool) ini_get('session.cookie_httponly'),
            'samesite' => ini_get('session.cookie_samesite') ?: 'Lax',
        ]);
        session_start();
    }

     // Verificar autenticación
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: ' . $rutaLogin);
        exit;
    }
    //*************************/
    // Verificar que la sesión no haya sido invalidada
    if (!isset($_SESSION['session_version'])) {
        $_SESSION = [];
        session_destroy();

        header('Location: ' . $rutaLogin);
        exit;
    }

    require_once __DIR__ . '/../../src/conexion_bd.php';

    try {

        $pdo = obtenerConexionBD();

        $stmt = $pdo->prepare(
            "SELECT session_version
            FROM usuario
            WHERE id_usuario = :id_usuario"
        );

        $stmt->execute([
            'id_usuario' => $_SESSION['id_usuario']
        ]);

        $version_actual = $stmt->fetchColumn();

        if (
            $version_actual === false ||
            (int) $version_actual !==
            (int) $_SESSION['session_version']
        ) {

            $_SESSION = [];
            session_destroy();

            header('Location: ' . $rutaLogin);
            exit;
        }

    } catch (PDOException $e) {

        error_log($e->getMessage());

        http_response_code(503);
        exit('No se pudo verificar la sesión.');
    }

    //*************************/

    # 2) Tiempo de inactividad permitido (en segundos)
    $tiempo_inactividad = (30 * 60);

    # 3) Verificar inactividad
    if (isset($_SESSION['ultima_actividad'])) {
        $inactivo = time() - $_SESSION['ultima_actividad'];

        if ($inactivo > $tiempo_inactividad) {
            # Destruir sesión
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(), '',
                    [
                        'expires'  => time() - 42000,
                        'path'     => $params['path'],
                        'domain'   => $params['domain'],
                        'secure'   => $params['secure'],
                        'httponly' => $params['httponly'],
                        'samesite' => $params['samesite'] ?? 'Lax',
                    ]
                );
            }
            session_destroy();

            # Redirigir al login
            header('Location: ' . $rutaLogin . '?expirada=1');
            exit;
        }
    }

    # 4) Renovar marca de tiempo
    $_SESSION['ultima_actividad'] = time();
}