<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/contratos_asignaciones_helper.php';
require_once 'includes/contratos_module.php';
require_once 'includes/registros_validacion_helper.php';
require_once 'includes/contratos_economia_module.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos_asignaciones.view');

$user_id = $auth->getUserId();
$user_name = $auth->getUserName();
$modal = !empty($_GET['modal']);
if($modal){header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');header('Pragma: no-cache');}

$id = (int) ($_GET['id'] ?? 0);
$contrato_id = (int) ($_GET['contrato_id'] ?? 0);

$mensaje = isset($_GET['mensaje']) && $_GET['mensaje'] === 'asignacion_actualizada'
    ? 'Asignación actualizada exitosamente.' : '';

if ($id) {
    $asignacion = contratos_asignaciones_obtener($pdo, $id);
    if (!$asignacion) {
        header('Location: '.ContratoRoutes::asignaciones(['error'=>'Asignación no encontrada']));
        exit;
    }
    contratos_asignaciones_exigir_acceso_asignacion($pdo, $user_id, $user_name, $asignacion);
    $contrato_id = (int) $asignacion['contrato_id'];
    $asignaciones = [$asignacion];
    $modo = 'detalle';
} elseif ($contrato_id) {
    $stmt = $pdo->prepare("
        SELECT c.*, cli.nombre AS cliente_nombre
        FROM contratos c
        JOIN clientes cli ON c.cliente_id = cli.id
        WHERE c.id = ?
    ");
    $stmt->execute([$contrato_id]);
    $contrato = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$contrato) {
        header('Location: '.ContratoRoutes::asignaciones(['error'=>'Contrato no encontrado']));
        exit;
    }
    contratos_asignaciones_exigir_acceso_contrato($pdo, $user_id, $user_name, $contrato_id);

    $asignaciones = [];
    $modo = 'contrato';
} else {
    header('Location: '.ContratoRoutes::asignaciones(['error'=>'Parámetros inválidos']));
    exit;
}

$horas_cargadas_contrato = contratos_asignaciones_horas_cargadas_contrato($pdo, $contrato_id);
$horas_presupuestadas = (float) ($modo === 'detalle' ? $asignacion['contrato_horas_estimadas'] : $contrato['horas_estimadas']);
$porcentaje = contratos_asignaciones_porcentaje_uso($horas_cargadas_contrato, $horas_presupuestadas);
$puede_gestionar_contrato = contratos_asignaciones_puede_gestionar_contrato(
    $pdo,
    $user_id,
    $user_name,
    $contrato_id
);
$puede_ver_ejecucion = $modo === 'detalle' && !empty($asignacion['ejecucion_id'])
    ? ContratoTaskPolicy::puedeVerEjecucion($pdo, (int)$user_id, (string)$user_name, (int)$asignacion['ejecucion_id'])
    : false;

foreach ($asignaciones as &$a) {
    $a['horas_registradas'] = contratos_asignaciones_horas_registradas_asignacion($pdo, (int) $a['id']);
    $a['horas_cargadas'] = contratos_asignaciones_horas_cargadas_asignacion($pdo, (int) $a['id']);
    $a['resumen_estimacion'] = contratos_asignaciones_resumen_estimacion_tarea(
        $a['horas_estimadas'] !== null ? (float)$a['horas_estimadas'] : null,
        (float)$a['horas_registradas'],
        (string)$a['estado']
    );
}
unset($a);

$participantes_resumen = [];
$tareas_contractuales = [];
if ($modo === 'contrato') {
    $condicionHoras = contratos_asignaciones_condicion_horas_cuentan_contrato('r');
    $stmt = $pdo->prepare("
        SELECT u.id AS usuario_id,
               u.name AS usuario_nombre,
               CASE WHEN u.id = ? THEN 1 ELSE 0 END AS es_responsable,
               cp.nombre AS cargo_profesional,
               COALESCE(hr.horas_cargadas, 0) AS horas_cargadas,
               COALESCE(hr.registros_total, 0) AS registros_total
        FROM (
            SELECT DISTINCT usuario_id
            FROM contratos_asignaciones
            WHERE contrato_id = ?
              AND tipo = 'acceso'
              AND estado IN ('pendiente', 'en_progreso')
        ) participantes
        JOIN users u ON u.id = participantes.usuario_id
        LEFT JOIN cargos_profesionales cp ON cp.id = u.cargo_profesional_id
        LEFT JOIN (
            SELECT r.user_id,
                   COUNT(*) AS registros_total,
                   SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60) AS horas_cargadas
            FROM registros r
            WHERE r.contrato_id = ?
              AND r.hora_inicio IS NOT NULL
              AND r.hora_fin IS NOT NULL
              AND {$condicionHoras}
            GROUP BY r.user_id
        ) hr ON hr.user_id = u.id
        ORDER BY es_responsable DESC, u.name
    ");
    $stmt->execute([(int) ($contrato['responsable_id'] ?? 0), $contrato_id, $contrato_id]);
    $participantes_resumen = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("
        SELECT ca.*, e.titulo AS ejecucion_titulo,
               tc.nombre AS tarea_catalogo_nombre,
               COALESCE(resp.responsables_nombres, u.name) AS responsables_nombres,
               COALESCE(hr.registros_total, 0) AS registros_total,
               COALESCE(hr.horas_reales, 0) AS horas_reales
        FROM contratos_asignaciones ca
        LEFT JOIN contratos_ejecuciones e ON e.id = ca.ejecucion_id
        LEFT JOIN contratos_tareas_catalogo tc ON tc.id = ca.tarea_catalogo_id
        LEFT JOIN users u ON u.id = ca.usuario_id
        LEFT JOIN (
            SELECT ar.asignacion_id,
                   GROUP_CONCAT(DISTINCT ur.name ORDER BY ar.es_principal DESC, ur.name SEPARATOR ', ') AS responsables_nombres
            FROM contratos_asignacion_responsables ar
            JOIN users ur ON ur.id = ar.usuario_id
            GROUP BY ar.asignacion_id
        ) resp ON resp.asignacion_id = ca.id
        LEFT JOIN (
            SELECT r.contrato_asignacion_id,
                   COUNT(*) AS registros_total,
                   SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60) AS horas_reales
            FROM registros r
            WHERE r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL
            GROUP BY r.contrato_asignacion_id
        ) hr ON hr.contrato_asignacion_id = ca.id
        WHERE ca.contrato_id = ? AND ca.tipo = 'tarea'
        ORDER BY ca.fecha_limite IS NULL, ca.fecha_limite, ca.created_at
    ");
    $stmt->execute([$contrato_id]);
    $tareas_contractuales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($tareas_contractuales as &$tareaContractual) {
        $tareaContractual['resumen_estimacion'] = contratos_asignaciones_resumen_estimacion_tarea(
            $tareaContractual['horas_estimadas'] !== null ? (float) $tareaContractual['horas_estimadas'] : null,
            (float) $tareaContractual['horas_reales'],
            (string) $tareaContractual['estado']
        );
    }
    unset($tareaContractual);
}

if ($modo === 'detalle') {
    $asignacion = $asignaciones[0];
    $responsables_asignacion=(new ContratoAsignacionRepository($pdo))->responsables((int)$asignacion['id']);
}

$registros = [];
if ($modo === 'detalle') {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name AS usuario_nombre, COALESCE(a.descripcion, ca.titulo) AS actividad_nombre,
               ca.estado AS asignacion_estado, ca.cancelacion_horas
        FROM registros r
        JOIN users u ON r.user_id = u.id
        LEFT JOIN actividades a ON r.actividad_id = a.id
        LEFT JOIN contratos_asignaciones ca ON r.contrato_asignacion_id = ca.id
        WHERE r.contrato_asignacion_id = ?
        ORDER BY r.fecha_actividad DESC, r.hora_inicio DESC
    ");
    $stmt->execute([$id]);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name AS usuario_nombre, COALESCE(a.descripcion, ca.titulo) AS actividad_nombre,
               ca.titulo AS asignacion_titulo, ca.estado AS asignacion_estado, ca.cancelacion_horas
        FROM registros r
        JOIN users u ON r.user_id = u.id
        LEFT JOIN actividades a ON r.actividad_id = a.id
        LEFT JOIN contratos_asignaciones ca ON r.contrato_asignacion_id = ca.id
        WHERE r.contrato_id = ?
        ORDER BY r.fecha_actividad DESC, r.hora_inicio DESC
        LIMIT 100
    ");
    $stmt->execute([$contrato_id]);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$totales_registros = ['normales' => 0.0, 'extras' => 0.0, 'total' => 0.0, 'en_contrato' => 0.0];
foreach ($registros as &$reg) {
    $cal = calcularHorasNormalesYExtrasRegistro(
        $reg['hora_inicio'] ?? '',
        $reg['hora_fin'] ?? '',
        $reg['fecha_actividad']
    );
    $reg['horas_normales'] = $cal['horas_normales'];
    $reg['horas_extras'] = $cal['horas_extras'];
    $reg['horas_total'] = round($cal['horas_normales'] + $cal['horas_extras'], 2);
    $reg['excluida_contrato'] = (
        ($reg['asignacion_estado'] ?? '') === 'cancelada'
        && ($reg['cancelacion_horas'] ?? '') === 'excluir'
    );
    $reg['cuenta_contrato'] = !$reg['excluida_contrato'];

    $totales_registros['normales'] += $cal['horas_normales'];
    $totales_registros['extras'] += $cal['horas_extras'];
    $totales_registros['total'] += $reg['horas_total'];
    if ($reg['cuenta_contrato']) {
        $totales_registros['en_contrato'] += $reg['horas_total'];
    }
}
unset($reg);

$puede_ver_economia = $auth->isAdmin() && !$modal;
$economia_disponible = false;
$resumen_economico = null;
if ($puede_ver_economia) {
    $economiaRepo = contratos_economia_repository($pdo);
    $economia_disponible = $economiaRepo->schemaDisponible();
    if ($economia_disponible) {
        $resumen_economico = contratos_economia_service($pdo)->resumenContrato($contrato_id, true);
    }
}

$page_title = $modo === 'detalle' ? 'Detalle de Asignación' : 'Asignaciones del Contrato';
require dirname(__DIR__, 3).'/views/contratos/asignacion_ver.php';
