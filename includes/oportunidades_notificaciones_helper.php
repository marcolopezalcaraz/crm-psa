<?php
/**
 * Notificaciones automáticas por correo al responsable de oportunidades/propuestas.
 */

function oportunidades_avisos_responsable_ensure_table(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS oportunidades_avisos_responsable (
            oportunidad_id INT NOT NULL,
            tipo_aviso VARCHAR(30) NOT NULL,
            fecha_referencia DATE NOT NULL,
            enviado_en DATETIME NOT NULL,
            PRIMARY KEY (oportunidad_id, tipo_aviso, fecha_referencia),
            KEY idx_enviado_en (enviado_en)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $done = true;
}

function oportunidades_notificacion_es_entorno_local(): bool
{
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    return $host === 'localhost'
        || str_starts_with($host, '127.0.0.1')
        || (bool) preg_match('/^localhost:\d+$/', $host);
}

function oportunidades_notificacion_base_url(): string
{
    if (!defined('CRM_PUBLIC_URL')) {
        $config = __DIR__ . '/config.php';
        if (is_readable($config)) {
            require_once $config;
        }
    }

    if (defined('CRM_PUBLIC_URL')) {
        $url = rtrim((string) CRM_PUBLIC_URL, '/');
        // En servidor real nunca usar localhost en correos (config desactualizado)
        if ($url !== '' && stripos($url, 'localhost') === false) {
            return $url;
        }
        if (!oportunidades_notificacion_es_entorno_local()) {
            return 'https://crm.example.invalid';
        }
        return $url !== '' ? $url : 'http://localhost/diseno';
    }

    if (oportunidades_notificacion_es_entorno_local()) {
        return 'http://localhost/diseno';
    }

    return 'https://crm.example.invalid';
}

function oportunidades_notificacion_url_editar(int $oportunidad_id): string
{
    $base = oportunidades_notificacion_base_url();
    $path = '/oportunidades-editar.php?id=' . $oportunidad_id;
    return $base !== '' ? $base . $path : ltrim($path, '/');
}

function oportunidades_notificacion_url_propuestas(): string
{
    $base = oportunidades_notificacion_base_url();
    $path = '/oportunidades-propuestas.php#seccion-por-vencer';
    return $base !== '' ? $base . $path : ltrim($path, '/');
}

function oportunidades_notificacion_fetch_datos(PDO $pdo, int $oportunidad_id): ?array
{
    $stmt = $pdo->prepare("
        SELECT o.id, o.titulo, o.etapa, o.responsable_id, o.numero_propuesta,
               o.fecha_cierre_estimada, o.fecha_envio_propuesta, o.fecha_proximo_contacto,
               o.valor_propuesto, o.moneda, o.valor_moneda_origen, o.prioridad,
               o.referencia_excel,
               c.nombre AS cliente_nombre,
               cp.nombre AS prospecto_nombre,
               cp.empresa AS prospecto_empresa,
               u.name AS responsable_nombre,
               u.email AS responsable_email
        FROM oportunidades o
        LEFT JOIN clientes c ON o.cliente_id = c.id
        LEFT JOIN clientes_potenciales cp ON o.cliente_potencial_id = cp.id
        LEFT JOIN users u ON o.responsable_id = u.id
        WHERE o.id = ?
        LIMIT 1
    ");
    $stmt->execute([$oportunidad_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function oportunidades_notificacion_nombre_cliente(array $datos): string
{
    if (!empty($datos['cliente_nombre'])) {
        return (string) $datos['cliente_nombre'];
    }
    $nombre = trim((string) ($datos['prospecto_nombre'] ?? ''));
    $empresa = trim((string) ($datos['prospecto_empresa'] ?? ''));
    if ($nombre !== '' && $empresa !== '' && $nombre !== $empresa) {
        return $nombre . ' (' . $empresa . ')';
    }
    return $nombre !== '' ? $nombre : ($empresa !== '' ? $empresa : '—');
}

function oportunidades_notificacion_formatear_fecha(?string $fecha): string
{
    if ($fecha === null || trim($fecha) === '') {
        return '—';
    }
    $ts = strtotime($fecha);
    return $ts ? date('d/m/Y', $ts) : $fecha;
}

function oportunidades_notificacion_etiqueta_tipo(string $tipo): string
{
    $map = [
        'creada_propuesta' => 'Nueva oportunidad en etapa Propuesta',
        'etapa_cambio' => 'Cambio de etapa',
        'editada_propuesta' => 'Propuesta actualizada',
        'por_vencer_7d' => 'Propuesta por vencer (7 días)',
        'por_vencer_hoy' => 'Propuesta vence hoy',
    ];
    return $map[$tipo] ?? 'Notificación de oportunidad';
}

/**
 * @return array{enviado:bool,error:?string}
 */
function oportunidades_notificacion_enviar_email(array $datos, string $tipo, array $extra = []): array
{
    $email = trim((string) ($datos['responsable_email'] ?? ''));
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['enviado' => false, 'error' => 'Responsable sin correo válido'];
    }

    if (!class_exists('EmailService')) {
        $svc = __DIR__ . '/email_service.php';
        if (is_readable($svc)) {
            require_once $svc;
        }
    }
    if (!class_exists('EmailService')) {
        return ['enviado' => false, 'error' => 'EmailService no disponible'];
    }

    $etiqueta = oportunidades_notificacion_etiqueta_tipo($tipo);
    $tituloOpp = trim((string) ($datos['titulo'] ?? ''));
    $asunto = '[Russell Bedford CRM] ' . $etiqueta . ' — ' . $tituloOpp . ' (#' . (int) $datos['id'] . ')';

    $nombreResp = trim((string) ($datos['responsable_nombre'] ?? 'Responsable'));
    $variables = [
        'nombre' => $nombreResp,
        'tipo' => $tipo,
        'titulo_aviso' => $etiqueta,
        'numero_propuesta' => !empty($datos['numero_propuesta'])
            ? 'N.º ' . (int) $datos['numero_propuesta'] : 'Oportunidad #' . (int) $datos['id'],
        'titulo' => $tituloOpp,
        'cliente' => oportunidades_notificacion_nombre_cliente($datos),
        'etapa' => (string) ($datos['etapa'] ?? ''),
        'etapa_anterior' => (string) ($extra['etapa_anterior'] ?? ''),
        'valor' => oportunidades_formatear_valor_propuesta($datos),
        'cierre_estimado' => oportunidades_notificacion_formatear_fecha($datos['fecha_cierre_estimada'] ?? null),
        'url' => oportunidades_notificacion_url_editar((int) $datos['id']),
    ];

    try {
        $mail = new EmailService();
        $mail->enviarEmailCorporativo(
            $email,
            $nombreResp,
            $asunto,
            'oportunidades/notificacion',
            $variables
        );
        return ['enviado' => true, 'error' => null];
    } catch (Throwable $e) {
        error_log('oportunidades_notificacion_enviar_email: ' . $e->getMessage());
        return ['enviado' => false, 'error' => $e->getMessage()];
    }
}

function oportunidades_notificar_responsable_tras_crear(PDO $pdo, int $oportunidad_id, string $etapa): void
{
    if ($etapa !== 'Propuesta') {
        return;
    }
    try {
        $datos = oportunidades_notificacion_fetch_datos($pdo, $oportunidad_id);
        if (!$datos || empty($datos['responsable_id'])) {
            return;
        }
        oportunidades_notificacion_enviar_email($datos, 'creada_propuesta');
    } catch (Throwable $e) {
        error_log('oportunidades_notificar_responsable_tras_crear: ' . $e->getMessage());
    }
}

/**
 * @param array<string,mixed>|null $anterior Datos previos (etapa, responsable_id).
 */
function oportunidades_notificar_responsable_tras_actualizar(PDO $pdo, int $oportunidad_id, ?array $anterior = null): void
{
    try {
        $datos = oportunidades_notificacion_fetch_datos($pdo, $oportunidad_id);
        if (!$datos || empty($datos['responsable_id'])) {
            return;
        }

        $etapaNueva = (string) ($datos['etapa'] ?? '');
        $etapaAnterior = $anterior !== null ? (string) ($anterior['etapa'] ?? '') : '';

        if ($etapaAnterior !== '' && $etapaAnterior !== $etapaNueva) {
            oportunidades_notificacion_enviar_email($datos, 'etapa_cambio', [
                'etapa_anterior' => $etapaAnterior,
                'etapa_nueva' => $etapaNueva,
            ]);
            return;
        }

        if ($etapaNueva === 'Propuesta' || !empty($datos['referencia_excel'])) {
            oportunidades_notificacion_enviar_email($datos, 'editada_propuesta');
        }
    } catch (Throwable $e) {
        error_log('oportunidades_notificar_responsable_tras_actualizar: ' . $e->getMessage());
    }
}

function oportunidades_propuestas_sql_vencimiento_abiertas(): string
{
    return "
        o.etapa NOT IN ('Cerrado Ganado', 'Cerrado Perdido')
        AND o.fecha_cierre_estimada IS NOT NULL
        AND o.responsable_id IS NOT NULL
    ";
}

/**
 * @return array<int, array<string,mixed>>
 */
function oportunidades_propuestas_pendientes_aviso_vencimiento(PDO $pdo, string $tipoAviso): array
{
    oportunidades_avisos_responsable_ensure_table($pdo);

    if ($tipoAviso === 'por_vencer_7d') {
        $condicionFecha = 'o.fecha_cierre_estimada = DATE_ADD(CURDATE(), INTERVAL 7 DAY)';
    } elseif ($tipoAviso === 'por_vencer_hoy') {
        $condicionFecha = 'o.fecha_cierre_estimada = CURDATE()';
    } else {
        return [];
    }

    $sql = "
        SELECT o.id, o.titulo, o.etapa, o.responsable_id, o.numero_propuesta,
               o.fecha_cierre_estimada, o.fecha_envio_propuesta, o.fecha_proximo_contacto,
               o.valor_propuesto, o.moneda, o.valor_moneda_origen, o.prioridad,
               o.referencia_excel,
               c.nombre AS cliente_nombre,
               cp.nombre AS prospecto_nombre,
               cp.empresa AS prospecto_empresa,
               u.name AS responsable_nombre,
               u.email AS responsable_email,
               DATEDIFF(o.fecha_cierre_estimada, CURDATE()) AS dias_restantes
        FROM oportunidades o
        LEFT JOIN clientes c ON o.cliente_id = c.id
        LEFT JOIN clientes_potenciales cp ON o.cliente_potencial_id = cp.id
        LEFT JOIN users u ON o.responsable_id = u.id
        WHERE " . oportunidades_propuestas_sql_vencimiento_abiertas() . "
          AND ($condicionFecha)
          AND u.email IS NOT NULL AND TRIM(u.email) <> ''
          AND NOT EXISTS (
              SELECT 1 FROM oportunidades_avisos_responsable a
              WHERE a.oportunidad_id = o.id
                AND a.tipo_aviso = ?
                AND a.fecha_referencia = o.fecha_cierre_estimada
          )
        ORDER BY o.responsable_id ASC, o.fecha_cierre_estimada ASC, o.numero_propuesta ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$tipoAviso]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function oportunidades_propuestas_registrar_avisos_vencimiento(PDO $pdo, array $filas, string $tipoAviso): void
{
    if ($filas === []) {
        return;
    }
    oportunidades_avisos_responsable_ensure_table($pdo);
    $stmt = $pdo->prepare("
        INSERT INTO oportunidades_avisos_responsable (oportunidad_id, tipo_aviso, fecha_referencia, enviado_en)
        VALUES (?, ?, ?, NOW())
    ");
    foreach ($filas as $fila) {
        $stmt->execute([
            (int) $fila['id'],
            $tipoAviso,
            $fila['fecha_cierre_estimada'],
        ]);
    }
}

/**
 * Cron diario: avisos 7 días antes y el día del vencimiento.
 *
 * @return array<string,mixed>
 */
function oportunidades_propuestas_procesar_avisos_vencimiento(PDO $pdo): array
{
    $resultado = [
        'por_vencer_7d' => 0,
        'por_vencer_hoy' => 0,
        'emails_enviados' => 0,
        'emails_error' => 0,
        'errores' => [],
    ];

    foreach (['por_vencer_7d', 'por_vencer_hoy'] as $tipo) {
        $pendientes = oportunidades_propuestas_pendientes_aviso_vencimiento($pdo, $tipo);
        $resultado[$tipo] = count($pendientes);

        foreach ($pendientes as $fila) {
            $envio = oportunidades_notificacion_enviar_email($fila, $tipo);
            if ($envio['enviado']) {
                oportunidades_propuestas_registrar_avisos_vencimiento($pdo, [$fila], $tipo);
                $resultado['emails_enviados']++;
            } else {
                $resultado['emails_error']++;
                $resultado['errores'][] = '#' . (int) $fila['id'] . ': ' . ($envio['error'] ?? 'error');
            }
        }
    }

    return $resultado;
}
