<?php
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/clientes_module.php';

$auth = new AuthMiddleware();
$auth->requirePermission('registros.view');
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();
$page_title = 'Reporte de Clientes | Russell Bedford Paraguay';
$include_datatables = true;
$include_charts = true;

try {
    extract(clientes_reporte_service($pdo)->reporte($_GET), EXTR_SKIP);
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    $mensaje_error = $e->getMessage();
    extract(clientes_reporte_service($pdo)->reporte([]), EXTR_SKIP);
} catch (Throwable $e) {
    error_log('Error generando reporte de clientes: '.$e->getMessage());
    http_response_code(500);
    die('No se pudo generar el reporte de clientes.');
}
require dirname(__DIR__,3).'/views/reportes/clientes.php';
