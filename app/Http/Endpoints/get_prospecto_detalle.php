<?php
require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__, 3) . '/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 3) . '/includes/rbac_config.php';
require_once dirname(__DIR__, 3) . '/includes/db.php';
require_once dirname(__DIR__, 3) . '/includes/crm_flujo_helper.php';
require_once dirname(__DIR__, 3) . '/includes/prospectos_module.php';

$auth = new AuthMiddleware();
if (!$auth->hasAnyPermission(getActionPermissions('get_prospecto_detalle'))) {
    http_response_code(403);
    exit('<div class="alert alert-danger">Acceso denegado.</div>');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$datosDetalle = $id ? prospectos_controller($pdo)->datosDetalle((int) $id) : null;
if ($datosDetalle === null) {
    http_response_code(404);
    exit('<div class="alert alert-danger">Prospecto no encontrado.</div>');
}

$prospecto = $datosDetalle['prospecto'];
$contactos = $datosDetalle['contactos'];
$servicios_prospecto = $datosDetalle['servicios_prospecto'];
require dirname(__DIR__, 3) . '/views/prospectos/_detalle_modal.php';
