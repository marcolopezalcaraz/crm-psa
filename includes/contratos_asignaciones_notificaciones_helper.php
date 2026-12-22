<?php
/**
 * Notificaciones por correo — asignaciones por contrato.
 */

function contratos_asignaciones_notificacion_base_url(): string
{
    if (!defined('CRM_PUBLIC_URL')) {
        $config = __DIR__ . '/config.php';
        if (is_readable($config)) {
            require_once $config;
        }
    }

    if (defined('CRM_PUBLIC_URL')) {
        $url = rtrim((string) CRM_PUBLIC_URL, '/');
        if ($url !== '' && stripos($url, 'localhost') === false) {
            return $url;
        }
        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $esLocal = $host === 'localhost'
            || str_starts_with($host, '127.0.0.1')
            || (bool) preg_match('/^localhost:\d+$/', $host);
        if (!$esLocal) {
            return 'https://crm.example.invalid';
        }
        return $url !== '' ? $url : 'http://localhost/diseno';
    }

    return 'http://localhost/diseno';
}

function contratos_asignaciones_notificacion_url_usuario(): string
{
    return contratos_asignaciones_notificacion_base_url() . '/mis-asignaciones';
}

function contratos_asignaciones_notificacion_url_responsable(int $asignacionId): string
{
    return contratos_asignaciones_notificacion_base_url() . '/contratos/asignaciones/ver?id=' . $asignacionId;
}

function contratos_asignaciones_notificacion_formatear_fecha(?string $fecha): string
{
    if ($fecha === null || trim($fecha) === '') {
        return '—';
    }
    $ts = strtotime($fecha);
    return $ts ? date('d/m/Y', $ts) : $fecha;
}

function contratos_asignaciones_notificacion_fetch(PDO $pdo, int $asignacionId): ?array
{
    $stmt = $pdo->prepare("
        SELECT ca.*,
               c.numero_contrato, c.estado AS contrato_estado, c.responsable_id,
               cli.nombre AS cliente_nombre,
               u.name AS usuario_nombre,
               u.email AS usuario_email,
               resp.name AS responsable_nombre,
               resp.email AS responsable_email,
               ap.name AS asignado_por_nombre,
               a.descripcion AS actividad_nombre
        FROM contratos_asignaciones ca
        JOIN contratos c ON ca.contrato_id = c.id
        JOIN clientes cli ON c.cliente_id = cli.id
        JOIN users u ON ca.usuario_id = u.id
        LEFT JOIN users resp ON c.responsable_id = resp.id
        JOIN users ap ON ca.asignado_por = ap.id
        LEFT JOIN actividades a ON ca.actividad_id = a.id
        WHERE ca.id = ?
        LIMIT 1
    ");
    $stmt->execute([$asignacionId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function contratos_asignaciones_notificacion_responsables(PDO $pdo, int $asignacionId): array
{
    $stmt = $pdo->prepare('SELECT u.id, u.name, u.email
        FROM contratos_asignacion_responsables ar
        JOIN users u ON u.id = ar.usuario_id
        WHERE ar.asignacion_id = ? AND u.activo = 1
        ORDER BY ar.es_principal DESC, u.name');
    $stmt->execute([$asignacionId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function contratos_asignaciones_notificacion_enviar_responsables(PDO $pdo, array $datos, string $tipo, array $extra = []): void
{
    $responsables = contratos_asignaciones_notificacion_responsables($pdo, (int) $datos['id']);
    if (!$responsables && !empty($datos['usuario_email'])) {
        $responsables = [['name' => $datos['usuario_nombre'], 'email' => $datos['usuario_email']]];
    }
    foreach ($responsables as $responsable) {
        $destino = $datos;
        $destino['usuario_nombre'] = $responsable['name'];
        $destino['usuario_email'] = $responsable['email'];
        contratos_asignaciones_notificacion_enviar_email($destino, $tipo, $extra);
    }
}

function contratos_asignaciones_notificacion_etiqueta(string $tipo): string
{
    $map = [
        'nueva' => 'Nueva asignación por contrato',
        'completada' => 'Asignación marcada como completada',
        'cancelada' => 'Asignación cancelada',
        'horas_cargadas' => 'Horas cargadas en asignación por contrato',
    ];
    return $map[$tipo] ?? 'Notificación de asignación';
}

/**
 * @return array{enviado:bool,error:?string}
 */
function contratos_asignaciones_notificacion_enviar_email_destinatario(
    string $email,
    string $nombreDestinatario,
    string $asunto,
    string $htmlCuerpo,
    string $textoPlano,
    ?string $plantillaCorporativa = null,
    array $variablesPlantilla = []
): array {
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['enviado' => false, 'error' => 'Correo del destinatario no válido'];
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

    try {
        $mail = new EmailService();
        if ($plantillaCorporativa !== null) {
            $mail->enviarEmailCorporativo($email, $nombreDestinatario, $asunto, $plantillaCorporativa, $variablesPlantilla);
        } else {
            $mail->enviarEmail($email, $nombreDestinatario, $asunto, $htmlCuerpo, $textoPlano);
        }
        return ['enviado' => true, 'error' => null];
    } catch (Throwable $e) {
        error_log('contratos_asignaciones_notificacion_enviar_email_destinatario: ' . $e->getMessage());
        return ['enviado' => false, 'error' => $e->getMessage()];
    }
}

/**
 * @return array{enviado:bool,error:?string}
 */
function contratos_asignaciones_notificacion_enviar_email(array $datos, string $tipo, array $extra = []): array
{
    $email = trim((string) ($datos['usuario_email'] ?? ''));
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['enviado' => false, 'error' => 'Usuario asignado sin correo válido'];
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

    $etiqueta = contratos_asignaciones_notificacion_etiqueta($tipo);
    $tituloAsig = trim((string) ($datos['titulo'] ?? ''));
    $asunto = '[Russell Bedford CRM] ' . $etiqueta . ' — ' . $tituloAsig;

    $nombreUsuario = trim((string) ($datos['usuario_nombre'] ?? 'Usuario'));
    $horasEstimadas = isset($datos['horas_estimadas']) && $datos['horas_estimadas'] !== null && $datos['horas_estimadas'] !== ''
        ? number_format((float) $datos['horas_estimadas'], 1) . ' h'
        : 'Sin estimación';
    $variables = [
        'nombre' => $nombreUsuario,
        'tipo' => $tipo,
        'titulo' => $tituloAsig,
        'contrato' => (string) ($datos['numero_contrato'] ?? ''),
        'cliente' => (string) ($datos['cliente_nombre'] ?? ''),
        'actividad' => (string) ($datos['actividad_nombre'] ?? 'Sin actividad asociada'),
        'responsable_contrato' => (string) ($datos['responsable_nombre'] ?? 'Sin asignar'),
        'estado' => contratos_asignaciones_estado_label((string) ($datos['estado'] ?? '')),
        'estado_anterior' => !empty($extra['estado_anterior'])
            ? contratos_asignaciones_estado_label((string) $extra['estado_anterior']) : '',
        'estado_nuevo' => !empty($extra['estado_nuevo'])
            ? contratos_asignaciones_estado_label((string) $extra['estado_nuevo']) : '',
        'fecha_limite' => contratos_asignaciones_notificacion_formatear_fecha($datos['fecha_limite'] ?? null),
        'horas_estimadas' => $horasEstimadas,
        'cancelacion_horas' => $tipo === 'cancelada' && !empty($datos['cancelacion_horas'])
            ? contratos_asignaciones_cancelacion_horas_label($datos['cancelacion_horas']) : '',
        'descripcion' => (string) ($datos['descripcion'] ?? ''),
        'url' => contratos_asignaciones_notificacion_url_usuario(),
    ];
    $plantilla = $tipo === 'nueva' ? 'contratos/nueva-tarea' : 'contratos/cambio-estado';

    return contratos_asignaciones_notificacion_enviar_email_destinatario(
        $email,
        $nombreUsuario,
        $asunto,
        '',
        '',
        $plantilla,
        $variables
    );
}

function contratos_asignaciones_notificar_usuario_nueva(PDO $pdo, int $asignacionId): void
{
    try {
        $datos = contratos_asignaciones_notificacion_fetch($pdo, $asignacionId);
        if (!$datos) {
            return;
        }
        contratos_asignaciones_notificacion_enviar_responsables($pdo, $datos, 'nueva');
    } catch (Throwable $e) {
        error_log('contratos_asignaciones_notificar_usuario_nueva: ' . $e->getMessage());
    }
}

function contratos_asignaciones_notificar_usuario_cambio_estado(
    PDO $pdo,
    int $asignacionId,
    string $estadoAnterior,
    string $estadoNuevo
): void {
    if ($estadoAnterior === $estadoNuevo) {
        return;
    }
    if (!in_array($estadoNuevo, ['completada', 'cancelada'], true)) {
        return;
    }

    try {
        $datos = contratos_asignaciones_notificacion_fetch($pdo, $asignacionId);
        if (!$datos) {
            return;
        }
        contratos_asignaciones_notificacion_enviar_responsables($pdo, $datos, $estadoNuevo, [
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $estadoNuevo,
        ]);
    } catch (Throwable $e) {
        error_log('contratos_asignaciones_notificar_usuario_cambio_estado: ' . $e->getMessage());
    }
}

function contratos_asignaciones_notificar_responsable_horas_cargadas(
    PDO $pdo,
    int $asignacionId,
    int $registroId,
    int $usuarioQueCargoId
): void {
    try {
        if (!function_exists('calcularHorasNormalesYExtrasRegistro')) {
            require_once __DIR__ . '/registros_validacion_helper.php';
        }

        $datos = contratos_asignaciones_notificacion_fetch($pdo, $asignacionId);
        if (!$datos) {
            return;
        }

        $responsableId = (int) ($datos['responsable_id'] ?? 0);
        if (!$responsableId || $responsableId === $usuarioQueCargoId) {
            return;
        }

        $email = trim((string) ($datos['responsable_email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $stmt = $pdo->prepare("
            SELECT r.*, COALESCE(a.descripcion, ca.titulo) AS actividad_registro
            FROM registros r
            LEFT JOIN actividades a ON r.actividad_id = a.id
            LEFT JOIN contratos_asignaciones ca ON ca.id = r.contrato_asignacion_id
            WHERE r.id = ? AND r.contrato_asignacion_id = ?
            LIMIT 1
        ");
        $stmt->execute([$registroId, $asignacionId]);
        $registro = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$registro) {
            return;
        }

        $etiqueta = contratos_asignaciones_notificacion_etiqueta('horas_cargadas');
        $tituloAsig = trim((string) ($datos['titulo'] ?? ''));
        $nombreUsuario = trim((string) ($datos['usuario_nombre'] ?? 'Usuario'));
        $nombreResp = trim((string) ($datos['responsable_nombre'] ?? 'Responsable'));
        $asunto = '[Russell Bedford CRM] ' . $etiqueta . ' — ' . $tituloAsig;

        $calculo = calcularHorasNormalesYExtrasRegistro(
            $registro['hora_inicio'] ?? '',
            $registro['hora_fin'] ?? '',
            $registro['fecha_actividad'] ?? ''
        );
        $variables = [
            'nombre' => $nombreResp,
            'usuario' => $nombreUsuario,
            'titulo' => $tituloAsig,
            'contrato' => (string) ($datos['numero_contrato'] ?? ''),
            'cliente' => (string) ($datos['cliente_nombre'] ?? ''),
            'fecha' => contratos_asignaciones_notificacion_formatear_fecha($registro['fecha_actividad'] ?? null),
            'horario' => substr((string) ($registro['hora_inicio'] ?? ''), 0, 5)
                . ' - ' . substr((string) ($registro['hora_fin'] ?? ''), 0, 5),
            'actividad_registro' => (string) ($registro['actividad_registro'] ?? 'Sin actividad asociada'),
            'horas_normales' => formatearHorasMinutosRegistro((float) $calculo['horas_normales']),
            'horas_extras' => formatearHorasMinutosRegistro((float) $calculo['horas_extras']),
            'comentario' => (string) ($registro['comentario_adicional'] ?? ''),
            'url' => contratos_asignaciones_notificacion_url_responsable($asignacionId),
        ];

        contratos_asignaciones_notificacion_enviar_email_destinatario(
            $email,
            $nombreResp,
            $asunto,
            '',
            '',
            'contratos/horas-cargadas',
            $variables
        );
    } catch (Throwable $e) {
        error_log('contratos_asignaciones_notificar_responsable_horas_cargadas: ' . $e->getMessage());
    }
}
