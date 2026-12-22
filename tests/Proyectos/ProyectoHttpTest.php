<?php

require __DIR__.'/../../includes/config.php';

$base = rtrim(getenv('CRM_TEST_BASE_URL') ?: 'http://127.0.0.1:8081', '/');
if(!in_array(DB_HOST,['localhost','127.0.0.1','::1'],true)||!in_array(parse_url($base,PHP_URL_HOST),['localhost','127.0.0.1','crm-public.localhost'],true)){
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require __DIR__.'/../../includes/db.php';
$front = str_contains($base, ':8081') || str_contains($base, 'crm-public.localhost');
$marca = bin2hex(random_bytes(5));
$password = 'Prueba-'.$marca;
$usuarios = [];
$cookies = [];
$proyectoId = 0;

function proyectoHttpRequest(string $url, string $cookie, ?array $post = null): array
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
    $body = (string) curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    return [$status, $body, $error];
}

function proyectoHttpAssertPage(array $response, string $context): string
{
    [$status, $body, $error] = $response;
    $badOutput = preg_match('/Fatal error|Uncaught (Error|Exception)|Parse error|<b>(?:Deprecated|Warning)<\/b>|(?:Deprecated|Warning):/i', $body);
    if ($status !== 200 || $error !== '' || $badOutput) {
        throw new RuntimeException("Fallo {$context}: HTTP {$status} {$error}");
    }
    return $body;
}

try {
    foreach (['admin', 'agente', 'usuario'] as $rol) {
        $email = "codex-proyectos-{$rol}-{$marca}@example.test";
        $pdo->prepare('INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,?)')
            ->execute(["Prueba proyectos {$rol}", $email, password_hash($password, PASSWORD_DEFAULT), $rol]);
        $usuarios[$rol] = ['id' => (int) $pdo->lastInsertId(), 'email' => $email];
        $cookies[$rol] = tempnam(sys_get_temp_dir(), 'crm-proyectos-');
        proyectoHttpAssertPage(
            proyectoHttpRequest($base.($front ? '/acceso' : '/index.php'), $cookies[$rol], ['email'=>$email,'password'=>$password]),
            "login {$rol}"
        );
    }

    $index = $front ? '/proyectos' : '/pm-dashboard.php';
    $crear = $front ? '/proyectos/nuevo' : '/pm-proyecto-crear.php';
    $ver = $front ? '/proyectos/ver' : '/pm-proyecto-ver.php';
    $editar = $front ? '/proyectos/editar' : '/pm-proyecto-editar.php';
    $tablero = $front ? '/proyectos/tablero' : '/pm-tablero.php';
    $misTareas = $front ? '/proyectos/mis-tareas' : '/pm-mis-tareas.php';
    $editarTarea = $front ? '/proyectos/tareas/editar' : '/pm-tarea-editar.php';
    $estadoTarea = $front ? '/proyectos/tareas/estado' : '/pm-api-tarea-estado.php';

    proyectoHttpAssertPage(proyectoHttpRequest($base.$index, $cookies['admin']), 'dashboard admin');
    proyectoHttpAssertPage(proyectoHttpRequest($base.$index, $cookies['agente']), 'dashboard agente');
    if($front){
        proyectoHttpAssertPage(proyectoHttpRequest($base.'/pm-dashboard.php',$cookies['admin']),'dashboard histórico admin');
        proyectoHttpAssertPage(proyectoHttpRequest($base.'/pm-mis-tareas.php',$cookies['usuario']),'mis tareas histórico usuario');
    }

    $nombre = 'Proyecto HTTP '.$marca;
    proyectoHttpAssertPage(proyectoHttpRequest($base.$crear, $cookies['agente'], [
        'nombre' => $nombre,
        'descripcion' => 'Proyecto temporal de prueba',
        'responsable_id' => $usuarios['agente']['id'],
        'fecha_inicio' => '2026-08-01',
        'fecha_fin' => '2026-08-31',
        'miembros' => [$usuarios['usuario']['id']],
    ]), 'crear proyecto como agente');

    $stmt = $pdo->prepare('SELECT id FROM pm_proyectos WHERE nombre = ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$nombre]);
    $proyectoId = (int) $stmt->fetchColumn();
    if ($proyectoId <= 0) {
        throw new RuntimeException('El alta no creó el proyecto.');
    }

    proyectoHttpAssertPage(proyectoHttpRequest($base.$editar.'?id='.$proyectoId, $cookies['agente'], [
        'id' => $proyectoId,
        'nombre' => $nombre.' editado',
        'descripcion' => 'Proyecto temporal actualizado',
        'responsable_id' => $usuarios['agente']['id'],
        'estado' => 'activo',
        'fecha_inicio' => '2026-08-01',
        'fecha_fin' => '2026-09-01',
        'miembros' => [$usuarios['usuario']['id']],
    ]), 'editar proyecto como agente');

    proyectoHttpAssertPage(proyectoHttpRequest($base.$ver.'?id='.$proyectoId, $cookies['agente'], [
        'crear_tarea' => 1,
        'titulo' => 'Tarea HTTP '.$marca,
        'descripcion' => 'Tarea temporal',
        'asignado_id' => $usuarios['usuario']['id'],
        'prioridad' => 'alta',
        'fecha_limite' => '2026-08-31',
    ]), 'crear tarea como agente');

    $stmt = $pdo->prepare('SELECT id FROM pm_tareas WHERE proyecto_id = ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$proyectoId]);
    $tareaId = (int) $stmt->fetchColumn();
    if ($tareaId <= 0) {
        throw new RuntimeException('El alta no creó la tarea.');
    }

    proyectoHttpAssertPage(proyectoHttpRequest($base.$ver.'?id='.$proyectoId, $cookies['usuario']), 'detalle como usuario');
    proyectoHttpAssertPage(proyectoHttpRequest($base.$misTareas, $cookies['usuario']), 'mis tareas como usuario');
    proyectoHttpAssertPage(proyectoHttpRequest($base.$editarTarea.'?id='.$tareaId, $cookies['usuario']), 'editar tarea como usuario');
    proyectoHttpAssertPage(proyectoHttpRequest($base.$tablero.'?proyecto_id='.$proyectoId, $cookies['usuario']), 'tablero como usuario');
    if($front){
        proyectoHttpAssertPage(proyectoHttpRequest($base.'/pm-proyecto-ver.php?id='.$proyectoId,$cookies['usuario']),'detalle histórico como usuario');
        proyectoHttpAssertPage(proyectoHttpRequest($base.'/pm-tablero.php?proyecto_id='.$proyectoId,$cookies['usuario']),'tablero histórico como usuario');
        proyectoHttpAssertPage(proyectoHttpRequest($base.'/pm-tarea-editar.php?id='.$tareaId,$cookies['usuario']),'tarea histórica como usuario');
    }

    [$status, $json, $error] = proyectoHttpRequest($base.$estadoTarea, $cookies['usuario'], [
        'tarea_id' => $tareaId,
        'proyecto_id' => $proyectoId,
        'estado' => 'en_progreso',
    ]);
    $payload = json_decode($json, true);
    if ($status !== 200 || $error !== '' || !is_array($payload) || empty($payload['ok'])) {
        throw new RuntimeException("Fallo cambio de estado: HTTP {$status} {$error} {$json}");
    }

    echo "ProyectoHTTP: OK\n";
} finally {
    if ($proyectoId > 0) {
        $pdo->prepare('DELETE FROM pm_tareas WHERE proyecto_id = ?')->execute([$proyectoId]);
        $pdo->prepare('DELETE FROM pm_proyecto_miembros WHERE proyecto_id = ?')->execute([$proyectoId]);
        $pdo->prepare('DELETE FROM pm_proyectos WHERE id = ?')->execute([$proyectoId]);
    }
    foreach ($usuarios as $usuario) {
        $pdo->prepare('DELETE FROM users WHERE email = ?')->execute([$usuario['email']]);
    }
    foreach ($cookies as $cookie) {
        if (is_file($cookie)) {
            unlink($cookie);
        }
    }
}
