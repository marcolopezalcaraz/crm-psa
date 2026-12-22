<?php

require __DIR__.'/../../includes/config.php';
$base = rtrim(getenv('CRM_TEST_BASE_URL') ?: 'http://127.0.0.1:8081', '/');
$host = parse_url($base, PHP_URL_HOST);
if (!in_array(DB_HOST, ['localhost', '127.0.0.1', '::1'], true) || !in_array($host, ['localhost', '127.0.0.1', 'crm-public.localhost'], true)) {
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require __DIR__.'/../../includes/db.php';

$marker = bin2hex(random_bytes(5));
$email = "codex-endpoints-{$marker}@example.test";
$password = 'Prueba-'.$marker;
$cookie = tempnam(sys_get_temp_dir(), 'crm-shared-');
$userId = 0;

function sharedRequest(string $url, string $cookie, ?array $post = null): array
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_TIMEOUT => 20,
    ]);
    if ($post !== null) {
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $body = (string)curl_exec($curl);
    $status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    return [$status, $body, $error];
}

function assertSharedResponse(array $response, string $context, array $statuses = [200]): string
{
    [$status, $body, $error] = $response;
    if (!in_array($status, $statuses, true) || $error !== '' || preg_match('/Fatal error|Uncaught (Error|Exception)|Parse error/i', $body)) {
        $detail = trim(preg_replace('/\s+/', ' ', strip_tags($body)));
        throw new RuntimeException("Fallo {$context}: HTTP {$status} {$error} ".substr($detail, 0, 400));
    }
    return $body;
}

try {
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,'admin')")
        ->execute(['Prueba endpoints compartidos', $email, password_hash($password, PASSWORD_DEFAULT)]);
    $userId = (int)$pdo->lastInsertId();
    assertSharedResponse(sharedRequest($base.'/acceso', $cookie, ['email' => $email, 'password' => $password]), 'login');

    $routes = [
        ['/catalogos/categorias/disponibles', 'categorías'],
        ['/catalogos/servicios/por-categoria?categoria_id=0', 'servicios por categoría'],
        ['/clientes/buscar?search=', 'clientes'],
        ['/prospectos/resumen?id=0', 'detalle de prospecto'],
    ];
    foreach ($routes as [$clean, $name]) {
        $allowed = $name === 'detalle de prospecto' ? [404] : [200];
        $cleanBody = assertSharedResponse(sharedRequest($base.$clean, $cookie), "{$name} limpio", $allowed);
        if ($name === 'clientes' && !is_array(json_decode($cleanBody, true))) {
            throw new RuntimeException('El buscador de clientes no respondió JSON válido.');
        }
    }

    echo "SharedEndpointsHTTP: OK\n";
} finally {
    if ($userId > 0) {
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]);
    }
    if (is_file($cookie)) {
        unlink($cookie);
    }
}
