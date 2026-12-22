<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/contratos_asignaciones_helper.php';

header('Content-Type: application/json; charset=utf-8');

$auth = new AuthMiddleware();
if (!$auth->getUserId()) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

if (!$auth->hasPermission('contratos_asignaciones.create')) {
    http_response_code(403);
    echo json_encode(['error' => 'Sin permiso']);
    exit;
}

$contrato_id = (int) ($_GET['contrato_id'] ?? 0);
if (!$contrato_id) {
    http_response_code(400);
    echo json_encode(['error' => 'contrato_id requerido']);
    exit;
}

$user_id = (int) $auth->getUserId();
$user_name = $auth->getUserName();

if (!contratos_asignaciones_puede_gestionar_contrato($pdo, $user_id, $user_name, $contrato_id)) {
    http_response_code(403);
    echo json_encode(['error' => 'No puede gestionar este contrato']);
    exit;
}

$usuarios = contratos_asignaciones_usuarios_permitidos_contrato($pdo, $contrato_id);
echo json_encode($usuarios);
