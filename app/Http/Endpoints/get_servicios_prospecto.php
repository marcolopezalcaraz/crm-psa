<?php
require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/crm_flujo_helper.php';
require_once 'includes/prospectos_module.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

if (!$rbac->hasAnyPermission(getActionPermissions('get_servicios_prospecto'))) {
    http_response_code(403);
    exit('Acceso denegado');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['prospecto_id'])) {
    $prospecto_id = intval($_GET['prospecto_id']);
    
    try {
        $servicios = (new ProspectoRepository($pdo))->serviciosSeleccionados($prospecto_id);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['servicios' => $servicios], JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        error_log('Error al cargar servicios del prospecto: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'No se pudieron cargar los servicios.']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Parámetros inválidos']);
}
