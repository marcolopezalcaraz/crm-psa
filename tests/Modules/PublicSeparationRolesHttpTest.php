<?php

require dirname(__DIR__, 2).'/includes/config.php';

$base = rtrim(getenv('CRM_TEST_BASE_URL') ?: 'http://127.0.0.1:8081', '/');
if(!in_array(DB_HOST,['localhost','127.0.0.1','::1'],true)||!in_array(parse_url($base,PHP_URL_HOST),['localhost','127.0.0.1','crm-public.localhost'],true)){
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require dirname(__DIR__, 2).'/includes/db.php';
$suffix = bin2hex(random_bytes(5));
$password = 'Prueba-'.$suffix;
$users = [];
$cookies = [];

function separationRequest(string $url, string $cookie, ?array $post = null): array
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 8,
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

try {
    foreach (['admin', 'agente', 'usuario'] as $role) {
        $email = "codex-separacion-{$role}-{$suffix}@example.test";
        $pdo->prepare('INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,?)')
            ->execute(["Prueba {$role}", $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        $users[] = $email;
        $cookie = tempnam(sys_get_temp_dir(), 'crm-separation-');
        $cookies[] = $cookie;
        [$status, , $error] = separationRequest($base.'/acceso', $cookie, ['email'=>$email, 'password'=>$password]);
        if (!in_array($status, [302, 303], true) || $error !== '') {
            throw new RuntimeException("No se pudo iniciar sesión como {$role}: HTTP {$status} {$error}");
        }

        $routes = match ($role) {
            'admin' => ['/inicio', '/administracion/categorias', '/administracion/entes', '/administracion/rubros', '/administracion/permisos', '/actividades/crm'],
            'agente' => ['/dashboard-actividades', '/perfil', '/contactos', '/contactos/nuevo'],
            default => ['/mi-dashboard', '/perfil', '/contactos', '/contactos/nuevo'],
        };
        foreach ($routes as $route) {
            [$status, $body, $error] = separationRequest($base.$route, $cookie);
            if ($status !== 200 || $error !== '' || preg_match('/Fatal error|Uncaught (?:Error|Exception)|Parse error|<b>(?:Warning|Deprecated)<\/b>/i', $body)) {
                throw new RuntimeException("Falló {$role} {$route}: HTTP {$status} {$error}");
            }
            if(str_contains($body,'name="password"')||str_contains($body,'Acceso denegado')){
                throw new RuntimeException("La ruta {$route} no conservó el acceso autenticado de {$role}.");
            }
            if ($route === '/actividades/crm' && !str_contains($body, '<base href="/">')) {
                throw new RuntimeException('El dashboard CRM de actividades no resuelve recursos desde la raíz pública.');
            }
            if ($route === '/contactos' && $role !== 'admin') {
                if (!str_contains($body, 'Agregar Contacto')) {
                    throw new RuntimeException("El rol {$role} no puede agregar contactos.");
                }
                if (str_contains($body, '/contactos/eliminar') || str_contains($body, 'contactos-eliminar.php')) {
                    throw new RuntimeException("El rol {$role} recibió una acción para eliminar contactos.");
                }
            }
        }
    }
    echo "PublicSeparationRolesHTTP: OK\n";
} finally {
    foreach ($users as $email) {
        $pdo->prepare('DELETE FROM users WHERE email=?')->execute([$email]);
    }
    foreach ($cookies as $cookie) {
        if (is_file($cookie)) unlink($cookie);
    }
}
