<?php
/**
 * Exporta seguimiento de propuestas a XLSX (misma estructura que Seguimiento_Propuestas_RBPY_v2.xlsx).
 */
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/oportunidades_campos_propuesta_helper.php';
require_once dirname(__DIR__, 2) . '/includes/oportunidades_export_xlsx_helper.php';

require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__, 2) . '/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 2) . '/includes/rbac_config.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

$current_page = 'oportunidades-propuestas.php';
$required_permissions = getPagePermissions($current_page);

if (!$rbac->hasAnyPermission($required_permissions)) {
    http_response_code(403);
    die('Acceso denegado.');
}

try {
    oportunidades_campos_propuesta_ensure_schema($pdo);
    oportunidades_propuestas_exportar_xlsx($pdo);
} catch (Throwable $e) {
    http_response_code(500);
    die('Error al exportar: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
