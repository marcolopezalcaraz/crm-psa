<?php

require __DIR__.'/../../includes/config.php';
$base = rtrim(getenv('CRM_TEST_BASE_URL') ?: 'http://127.0.0.1:8081', '/');
$host = parse_url($base, PHP_URL_HOST);
if (!in_array(DB_HOST, ['localhost', '127.0.0.1', '::1'], true) || !in_array($host, ['localhost', '127.0.0.1', 'crm-public.localhost'], true)) {
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require __DIR__.'/../../includes/db.php';
require_once __DIR__.'/../../app/Wiki/VideoCatalog.php';

$marker = bin2hex(random_bytes(5));
$email = "codex-wiki-{$marker}@example.test";
$password = 'Prueba-'.$marker;
$cookie = tempnam(sys_get_temp_dir(), 'crm-wiki-');
$userId = 0;

function wikiRequest(string $url, string $cookie, array $headers = [], ?array $post = null): array
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => $headers,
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

function assertWikiResponse(array $response, string $context, int $expected = 200): string
{
    [$status, $body, $error] = $response;
    if ($status !== $expected || $error !== '' || preg_match('/Fatal error|Uncaught (Error|Exception)|Parse error/i', $body)) {
        throw new RuntimeException("Fallo {$context}: HTTP {$status} {$error}");
    }
    return $body;
}

try {
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,'admin')")
        ->execute(['Prueba tutoriales', $email, password_hash($password, PASSWORD_DEFAULT)]);
    $userId = (int)$pdo->lastInsertId();

    assertWikiResponse(wikiRequest($base.'/acceso', $cookie, [], ['email' => $email, 'password' => $password]), 'login');

    foreach (['/wiki', '/wiki-faq.php'] as $route) {
        $body = assertWikiResponse(wikiRequest($base.$route, $cookie), "catálogo {$route}");
        if (!str_contains($body, 'Tutoriales en video')) {
            $detail = trim(preg_replace('/\s+/', ' ', strip_tags($body)));
            throw new RuntimeException("El catálogo {$route} no renderizó su contenido: ".substr($detail, 0, 300));
        }
    }
    foreach (['/wiki/video?id=flujo-general-crm', '/tutorial-ver.php?id=flujo-general-crm'] as $route) {
        $body = assertWikiResponse(wikiRequest($base.$route, $cookie), "visor {$route}");
        if (!str_contains($body, 'Flujo general del CRM')) {
            throw new RuntimeException("El visor {$route} no renderizó el tutorial.");
        }
    }

    $video = VideoCatalog::find(dirname(__DIR__, 2), 'flujo-general-crm');
    if ($video && $video['disponible']) {
        foreach (['/wiki/video/stream?id=flujo-general-crm', '/tutorial-video.php?id=flujo-general-crm'] as $route) {
            $body = assertWikiResponse(wikiRequest($base.$route, $cookie, ['Range: bytes=0-31']), "stream {$route}", 206);
            if (strlen($body) !== 32) {
                throw new RuntimeException("El stream {$route} no respetó el rango solicitado.");
            }
        }
    }

    echo "WikiHTTP: OK\n";
} finally {
    if ($userId > 0) {
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]);
    }
    if (is_file($cookie)) {
        unlink($cookie);
    }
}
