<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/contratos_asignaciones_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos_asignaciones.view');

$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();

$mensaje = '';
$mensaje_error = '';

if (isset($_GET['mensaje'])) {
    $mensajes = [
        'asignacion_creada' => 'Asignación creada exitosamente.',
        'asignacion_actualizada' => 'Asignación actualizada exitosamente.',
        'asignacion_eliminada' => 'Asignación eliminada exitosamente.',
    ];
    $mensaje = $mensajes[$_GET['mensaje']] ?? '';
}
if (isset($_GET['error'])) {
    $mensaje_error = $_GET['error'];
}

$contratos_con_asignacion = contratos_asignaciones_listar_contratos_vigentes($pdo, $user_id, $user_name);

$total_contratos = count($contratos_con_asignacion);
$contratos_alerta = 0;
$total_asignaciones_activas = 0;
$total_horas_presupuestadas = 0;
$total_horas_cargadas = 0;

foreach ($contratos_con_asignacion as $c) {
    $total_horas_presupuestadas += (float) ($c['horas_estimadas'] ?? 0);
    $total_horas_cargadas += (float) $c['horas_cargadas'];
    if ($c['porcentaje_uso'] !== null && $c['porcentaje_uso'] >= 80) {
        $contratos_alerta++;
    }
}

$total_asignaciones_activas = contratos_asignaciones_contar_activas($pdo, $user_id, $user_name);

$page_title = 'Asignación por Contrato';
$include_datatables = true;
require dirname(__DIR__,3).'/views/contratos/asignaciones_dashboard.php';
