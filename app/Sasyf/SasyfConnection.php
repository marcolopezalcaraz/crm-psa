<?php

final class SasyfConnection
{
    public static function connect(): PDO
    {
        if (!defined('SASYF_ENABLED') || !SASYF_ENABLED) {
            throw new RuntimeException('La integración con SASYF no está habilitada en este ambiente.');
        }

        $dsn = trim((string) (defined('SASYF_DSN') ? SASYF_DSN : ''));
        if ($dsn === '' || !preg_match('/^[A-Za-z0-9_.-]+$/', $dsn)) {
            throw new RuntimeException('La configuración del DSN de SASYF no es válida.');
        }

        $username = (string) (defined('SASYF_USER') ? SASYF_USER : '');
        $password = (string) (defined('SASYF_PASS') ? SASYF_PASS : '');
        return new PDO(
            'odbc:' . $dsn,
            $username !== '' ? $username : null,
            $password !== '' ? $password : null,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}
