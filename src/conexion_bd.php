<?php

declare(strict_types=1);

function obtenerConexionBD(): PDO
{
    $host = getenv('DB_HOST');
    $port = getenv('DB_PORT');
    $dbname = getenv('DB_NAME');
    $usuario = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');

    if (
        $host === false ||
        $port === false ||
        $dbname === false ||
        $usuario === false ||
        $password === false
    ) {
        throw new RuntimeException(
            'Faltan variables de conexión a PostgreSQL.'
        );
    }

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s',
        $host,
        $port,
        $dbname
    );

    return new PDO(
        $dsn,
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
}
