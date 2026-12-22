<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/contratos_asignaciones_helper.php';
require_once 'includes/contratos_module.php';
require_once 'includes/registros_validacion_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos_asignaciones.view');
$usuarioActualId = $auth->getUserId();
$usuarioActualNombre = $auth->getUserName();
$contratoId = (int) ($_GET['contrato_id'] ?? 0);
$participanteId = (int) ($_GET['usuario_id'] ?? 0);

if ($contratoId < 1 || $participanteId < 1) {
    header('Location: '.ContratoRoutes::asignaciones(['error' => 'Parámetros inválidos']));
    exit;
}

contratos_asignaciones_exigir_acceso_contrato($pdo, $usuarioActualId, $usuarioActualNombre, $contratoId);

$stmt = $pdo->prepare("SELECT c.id, c.numero_contrato, cli.nombre AS cliente_nombre
                       FROM contratos c JOIN clientes cli ON cli.id = c.cliente_id
                       WHERE c.id = ?");
$stmt->execute([$contratoId]);
$contrato = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$contrato) {
    header('Location: '.ContratoRoutes::asignaciones(['error' => 'Contrato no encontrado']));
    exit;
}

$stmt = $pdo->prepare("SELECT u.id, u.name, cp.nombre AS cargo_profesional
                       FROM users u
                       LEFT JOIN cargos_profesionales cp ON cp.id = u.cargo_profesional_id
                       WHERE u.id = ? AND EXISTS (
                           SELECT 1 FROM contratos_asignaciones ca
                           WHERE ca.contrato_id = ? AND ca.usuario_id = u.id AND ca.tipo = 'acceso'
                       )");
$stmt->execute([$participanteId, $contratoId]);
$participante = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$participante) {
    header('Location: '.ContratoRoutes::asignacionesContrato($contratoId, ['error' => 'Participante no encontrado']));
    exit;
}

$stmt = $pdo->prepare("SELECT DISTINCT e.id, e.titulo, e.periodo_desde, e.periodo_hasta, e.estado
                       FROM contratos_ejecuciones e
                       JOIN contratos_asignaciones ca ON ca.ejecucion_id = e.id
                       WHERE e.contrato_id = ? AND ca.usuario_id = ? AND ca.tipo = 'acceso'
                       ORDER BY e.created_at, e.id");
$stmt->execute([$contratoId, $participanteId]);
$ejecuciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT ca.*, e.titulo AS ejecucion_titulo, tc.nombre AS tarea_catalogo_nombre,
                              COALESCE(hr.registros_total, 0) AS registros_total,
                              COALESCE(hr.horas_reales, 0) AS horas_reales
                       FROM contratos_asignaciones ca
                       LEFT JOIN contratos_ejecuciones e ON e.id = ca.ejecucion_id
                       LEFT JOIN contratos_tareas_catalogo tc ON tc.id = ca.tarea_catalogo_id
                       LEFT JOIN (
                           SELECT r.contrato_asignacion_id, COUNT(*) AS registros_total,
                                  SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60) AS horas_reales
                           FROM registros r
                           WHERE r.user_id = ? AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL
                           GROUP BY r.contrato_asignacion_id
                       ) hr ON hr.contrato_asignacion_id = ca.id
                       WHERE ca.contrato_id = ? AND ca.tipo = 'tarea'
                         AND (ca.usuario_id = ? OR EXISTS (
                             SELECT 1 FROM contratos_asignacion_responsables ar
                             WHERE ar.asignacion_id = ca.id AND ar.usuario_id = ?
                         ))
                       ORDER BY ca.fecha_limite IS NULL, ca.fecha_limite, ca.created_at");
$stmt->execute([$participanteId, $contratoId, $participanteId, $participanteId]);
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($tareas as &$tarea) {
    $tarea['resumen_estimacion'] = contratos_asignaciones_resumen_estimacion_tarea(
        $tarea['horas_estimadas'] !== null ? (float) $tarea['horas_estimadas'] : null,
        (float) $tarea['horas_reales'],
        (string) $tarea['estado']
    );
}
unset($tarea);

$stmt = $pdo->prepare("SELECT r.*, COALESCE(a.descripcion, ca.titulo) AS actividad_nombre,
                              ca.titulo AS asignacion_titulo, ca.estado AS asignacion_estado, ca.cancelacion_horas,
                              e.titulo AS ejecucion_titulo
                       FROM registros r
                       LEFT JOIN actividades a ON a.id = r.actividad_id
                       LEFT JOIN contratos_asignaciones ca ON ca.id = r.contrato_asignacion_id
                       LEFT JOIN contratos_ejecuciones e ON e.id = ca.ejecucion_id
                       WHERE r.contrato_id = ? AND r.user_id = ?
                       ORDER BY r.fecha_actividad DESC, r.hora_inicio DESC
                       LIMIT 250");
$stmt->execute([$contratoId, $participanteId]);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totales = ['normales' => 0.0, 'extras' => 0.0, 'total' => 0.0, 'en_contrato' => 0.0];
foreach ($registros as &$registro) {
    $calculo = calcularHorasNormalesYExtrasRegistro($registro['hora_inicio'] ?? '', $registro['hora_fin'] ?? '', $registro['fecha_actividad']);
    $registro['horas_normales'] = $calculo['horas_normales'];
    $registro['horas_extras'] = $calculo['horas_extras'];
    $registro['horas_total'] = round($calculo['horas_normales'] + $calculo['horas_extras'], 2);
    $registro['excluida_contrato'] = ($registro['asignacion_estado'] ?? '') === 'cancelada' && ($registro['cancelacion_horas'] ?? '') === 'excluir';
    $totales['normales'] += $registro['horas_normales'];
    $totales['extras'] += $registro['horas_extras'];
    $totales['total'] += $registro['horas_total'];
    if (!$registro['excluida_contrato']) $totales['en_contrato'] += $registro['horas_total'];
}
unset($registro);

$page_title = 'Actividad del participante';
require dirname(__DIR__, 3).'/views/contratos/asignacion_participante.php';
