<?php
require_once dirname(__DIR__, 3).'/includes/db.php';
require_once dirname(__DIR__, 3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 3).'/includes/rbac_config.php';
require_once dirname(__DIR__, 3).'/includes/actividades_module.php';

header('Content-Type: application/json; charset=utf-8');
$auth = new AuthMiddleware($pdo);
$userId = (int)$auth->getUserId();
if (!$userId) {
    http_response_code(401);
    echo json_encode(['error'=>'No autorizado']);
    exit;
}

try {
    echo json_encode(actividades_registro_contexto($pdo)->obtener($userId), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('Contexto registro actividad: '.$e->getMessage());
    http_response_code(500);
    echo json_encode(['error'=>'No se pudo preparar el formulario.']);
}
