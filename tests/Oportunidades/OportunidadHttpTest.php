<?php

require __DIR__ . '/../../includes/db.php';

$baseUrl = rtrim(getenv('CRM_TEST_BASE_URL') ?: 'http://127.0.0.1:8081', '/');
$marca = bin2hex(random_bytes(5));
$email = "codex-oportunidades-{$marca}@example.test";
$password = 'Prueba-' . $marca;
$cookie = tempnam(sys_get_temp_dir(), 'crm-cookie-');

function solicitarOportunidad(string $url, string $cookie, ?array $post = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_TIMEOUT => 20,
    ]);
    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $body = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    return [$status, $body, $error];
}

try {
    $pdo->prepare("INSERT INTO users (name,email,password,debe_cambiar_password,activo,rol) VALUES (?,?,?,0,1,'admin')")
        ->execute(['Prueba oportunidades', $email, password_hash($password, PASSWORD_DEFAULT)]);

    [$status, $body, $error] = solicitarOportunidad($baseUrl . '/index.php', $cookie, [
        'email' => $email,
        'password' => $password,
    ]);
    if ($status !== 200 || $error !== '') {
        throw new RuntimeException("Fallo el login HTTP: {$status} {$error}");
    }

    $frontController = str_contains($baseUrl, ':8081') || str_contains($baseUrl, 'crm-public.localhost');
    $rutas = [
        $frontController ? '/oportunidades' : '/oportunidades-dashboard.php',
        $frontController ? '/oportunidades/nueva' : '/oportunidades-agregar.php',
        $frontController ? '/oportunidades/propuestas' : '/oportunidades-propuestas.php',
    ];

    $oportunidadId = (int) $pdo->query('SELECT id FROM oportunidades ORDER BY id LIMIT 1')->fetchColumn();
    if ($oportunidadId > 0) {
        $rutas[] = ($frontController ? '/oportunidades/editar' : '/oportunidades-editar.php') . '?id=' . $oportunidadId;
    }

    foreach ($rutas as $ruta) {
        [$status, $body, $error] = solicitarOportunidad($baseUrl . $ruta, $cookie);
        if ($status !== 200 || $error !== '' || preg_match('/Fatal error|Uncaught (Error|Exception)|Parse error/i', $body)) {
            throw new RuntimeException("Fallo {$ruta}: HTTP {$status} {$error}");
        }
    }

    echo "OportunidadHTTP: OK\n";
} finally {
    $pdo->prepare('DELETE FROM users WHERE email=?')->execute([$email]);
    if (is_file($cookie)) unlink($cookie);
}
