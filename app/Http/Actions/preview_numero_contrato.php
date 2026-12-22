<?php
/**
 * Vista previa del número de contrato (no consume correlativo).
 */
require_once dirname(__DIR__,3) . '/includes/db.php';
require_once dirname(__DIR__,3) . '/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3) . '/includes/rbac_config.php';
require_once dirname(__DIR__,3) . '/includes/contratos_codigo_helper.php';

header('Content-Type: application/json; charset=utf-8');

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

if (!$rbac->hasPermission('contratos.create')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Sin permiso']);
    exit;
}

$ejercicio = isset($_GET['ejercicio']) ? (int) $_GET['ejercicio'] : (int) date('Y');
$areaNegocio = isset($_GET['area_negocio']) ? trim((string) $_GET['area_negocio']) : '';

try {
    if (!contratos_area_negocio_es_valida($areaNegocio)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Seleccione un área de negocio válida.']);
        exit;
    }
    $area = contratos_codigo_desde_area_negocio($areaNegocio);
    $numero = contratos_vista_previa_numero($pdo, $ejercicio, $area);
    echo json_encode([
        'success' => true,
        'numero_contrato' => $numero,
        'area_codigo' => $area,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
