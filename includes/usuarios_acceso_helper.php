<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/email_service.php';

/**
 * Genera una contraseña temporal legible, sin caracteres ambiguos.
 */
function usuarios_generar_password_temporal(int $longitud = 14): string
{
    $mayusculas = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
    $minusculas = 'abcdefghijkmnopqrstuvwxyz';
    $numeros = '23456789';
    $simbolos = '!@#$%';
    $todos = $mayusculas . $minusculas . $numeros . $simbolos;

    $caracteres = [
        $mayusculas[random_int(0, strlen($mayusculas) - 1)],
        $minusculas[random_int(0, strlen($minusculas) - 1)],
        $numeros[random_int(0, strlen($numeros) - 1)],
        $simbolos[random_int(0, strlen($simbolos) - 1)],
    ];

    while (count($caracteres) < $longitud) {
        $caracteres[] = $todos[random_int(0, strlen($todos) - 1)];
    }

    for ($i = count($caracteres) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$caracteres[$i], $caracteres[$j]] = [$caracteres[$j], $caracteres[$i]];
    }

    return implode('', $caracteres);
}

/**
 * Envía las credenciales temporales. La contraseña nunca se registra en logs.
 */
function usuarios_enviar_acceso_temporal(string $email, string $nombre, string $passwordTemporal): bool
{
    $urlLogin = rtrim(CRM_PUBLIC_URL, '/') . '/acceso';
    $asunto = 'Acceso al sistema - Russell Bedford Paraguay';

    return enviarEmailCorporativo($email, $nombre, $asunto, 'auth/acceso-temporal', [
        'nombre' => $nombre,
        'email' => $email,
        'password_temporal' => $passwordTemporal,
        'url_acceso' => $urlLogin,
    ]);
}

