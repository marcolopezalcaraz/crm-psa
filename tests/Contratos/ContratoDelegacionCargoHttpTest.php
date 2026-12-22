<?php

require __DIR__.'/../../includes/config.php';

$baseUrl = rtrim(getenv('CRM_TEST_BASE_URL') ?: 'http://127.0.0.1:8081', '/');
if (!in_array(DB_HOST, ['localhost', '127.0.0.1', '::1'], true)
    || !in_array(parse_url($baseUrl, PHP_URL_HOST), ['localhost', '127.0.0.1', 'crm-public.localhost'], true)) {
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}

require __DIR__.'/../../includes/db.php';

function solicitarDelegacion(string $url, string $cookie, ?array $post = null): array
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

$ejecucion = $pdo->query("SELECT e.id, e.contrato_id
    FROM contratos_ejecuciones e JOIN contratos c ON c.id=e.contrato_id
    WHERE e.estado IN ('planificada','en_progreso')
      AND c.estado = 'vigente'
    ORDER BY e.id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$departamentoId = (int) $pdo->query('SELECT id FROM departamentos ORDER BY id LIMIT 1')->fetchColumn();
$seniorId = (int) $pdo->query("SELECT id FROM cargos_profesionales WHERE nivel_jerarquico=20 AND activo=1 LIMIT 1")->fetchColumn();
$juniorId = (int) $pdo->query("SELECT id FROM cargos_profesionales WHERE nivel_jerarquico=10 AND activo=1 LIMIT 1")->fetchColumn();
$actorId = (int) $pdo->query("SELECT id FROM users WHERE rol='admin' AND activo=1 ORDER BY id LIMIT 1")->fetchColumn();
if (!$ejecucion || !$departamentoId || !$seniorId || !$juniorId || !$actorId) {
    throw new RuntimeException('Faltan datos base para probar la delegación por cargo.');
}

$marca = bin2hex(random_bytes(5));
$password = 'Prueba-'.$marca;
$usuarios = [];
$accesos = [];
$cookies = [];

try {
    foreach ([['Senior', $seniorId], ['SeniorPar', $seniorId], ['Junior', $juniorId]] as [$etiqueta, $cargoId]) {
        $email = 'codex-delegacion-'.strtolower($etiqueta).'-'.$marca.'@example.test';
        $nombre = $etiqueta.' delegación '.$marca;
        $pdo->prepare('INSERT INTO users
            (name,email,password,debe_cambiar_password,activo,rol,departamento_id,cargo_profesional_id)
            VALUES(?,?,?,0,1,\'usuario\',?,?)')
            ->execute([$nombre, $email, password_hash($password, PASSWORD_DEFAULT), $departamentoId, $cargoId]);
        $usuarioId = (int) $pdo->lastInsertId();
        $usuarios[$etiqueta] = ['id'=>$usuarioId, 'email'=>$email, 'name'=>$nombre];
        $pdo->prepare("INSERT INTO contratos_asignaciones
            (contrato_id,ejecucion_id,tipo,usuario_id,departamento_id,titulo,descripcion,estado,asignado_por)
            VALUES(?,?,'acceso',?,?,?,'Acceso temporal de prueba','en_progreso',?)")
            ->execute([(int)$ejecucion['contrato_id'], (int)$ejecucion['id'], $usuarioId, $departamentoId, 'Acceso '.$nombre, $actorId]);
        $accesoId = (int) $pdo->lastInsertId();
        $accesos[] = $accesoId;
        $pdo->prepare('INSERT INTO contratos_asignacion_responsables
            (asignacion_id,usuario_id,es_principal,asignado_por) VALUES(?,?,1,?)')
            ->execute([$accesoId, $usuarioId, $actorId]);
    }

    foreach (['Senior', 'Junior'] as $etiqueta) {
        $cookie = tempnam(sys_get_temp_dir(), 'crm-cargo-');
        $cookies[] = $cookie;
        [$status, $body, $error] = solicitarDelegacion($baseUrl.'/index.php', $cookie, [
            'email'=>$usuarios[$etiqueta]['email'], 'password'=>$password,
        ]);
        if ($status !== 200 || $error !== '') throw new RuntimeException("Fallo login {$etiqueta}: HTTP {$status} {$error}");
        $usuarios[$etiqueta]['cookie'] = $cookie;
    }

    $rutaEjecucion = $baseUrl.'/contratos-ejecucion-ver.php?id='.(int)$ejecucion['id'];
    $rutaMisAsignaciones = $baseUrl.'/usuario-contratos-asignaciones.php';
    [$status, $body, $error] = solicitarDelegacion($rutaMisAsignaciones, $usuarios['Senior']['cookie']);
    if ($status !== 200 || $error !== '' || !str_contains($body, 'Gestionar tareas')) {
        throw new RuntimeException('El Senior no recibió el acceso directo desde sus ejecuciones habilitadas.');
    }
    [$status, $body, $error] = solicitarDelegacion($rutaMisAsignaciones, $usuarios['Junior']['cookie']);
    if ($status !== 200 || $error !== '' || str_contains($body, 'Gestionar tareas')) {
        throw new RuntimeException('El Junior recibió indebidamente la acción para gestionar tareas.');
    }

    [$status, $body, $error] = solicitarDelegacion($rutaEjecucion, $usuarios['Senior']['cookie']);
    if ($status !== 200 || $error !== '' || !str_contains($body, 'Nueva tarea') || str_contains($body, 'Guardar cambios') || str_contains($body, 'Participantes actuales') || str_contains($body, 'Actividades cargadas en esta ejecución')) {
        throw new RuntimeException('El Senior no recibió la vista operativa limitada de la ejecución.');
    }

    $rutaNueva = $baseUrl.'/contratos-asignacion-crear.php?ejecucion_id='.(int)$ejecucion['id'];
    [$status, $body, $error] = solicitarDelegacion($rutaNueva, $usuarios['Senior']['cookie']);
    if ($status !== 200 || $error !== ''
        || !str_contains($body, $usuarios['Junior']['name'])
        || !str_contains($body, $usuarios['SeniorPar']['name'])
        || str_contains($body, $usuarios['Senior']['name'].' — Senior')) {
        throw new RuntimeException('El formulario del Senior no quedó limitado a Juniors y otros Seniors de su equipo.');
    }
    [$status, $body, $error] = solicitarDelegacion($rutaNueva.'&modal=1', $usuarios['Senior']['cookie']);
    if ($status !== 200 || $error !== '' || !str_contains($body, 'contrato-task-modal-document') || !str_contains($body, 'name="modal" value="1"')) {
        throw new RuntimeException('El alta de tarea no se renderizó correctamente dentro del modal.');
    }

    [$status, $body, $error] = solicitarDelegacion($rutaNueva, $usuarios['Junior']['cookie']);
    if ($status !== 200 || $error !== '' || str_contains($body, 'Crear tarea contractual')) {
        throw new RuntimeException('El Junior pudo acceder indebidamente al alta de tareas.');
    }

    echo "ContratoDelegacionCargoHTTP: OK\n";
} finally {
    foreach ($accesos as $accesoId) {
        $pdo->prepare('DELETE FROM contratos_asignacion_responsables WHERE asignacion_id=?')->execute([$accesoId]);
        $pdo->prepare('DELETE FROM contratos_asignaciones WHERE id=?')->execute([$accesoId]);
    }
    foreach ($usuarios as $usuario) {
        if (!empty($usuario['id'])) $pdo->prepare('DELETE FROM users WHERE id=?')->execute([(int)$usuario['id']]);
    }
    foreach ($cookies as $cookie) {
        if (is_file($cookie)) unlink($cookie);
    }
}
