<?php
require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

if (!$auth->getUserId() || !$rbac->hasAnyPermission([
    'contactos.view', 'contactos.create', 'contactos.edit',
    'oportunidades.create', 'oportunidades.edit', 'oportunidades.view',
    'prospectos.edit', 'prospectos.view', 'clientes.edit', 'clientes.view',
])) {
    http_response_code(403);
    echo json_encode(['error' => 'Acceso denegado']);
    exit;
}

$entidadId = isset($_GET['entidad_id']) ? (int) $_GET['entidad_id'] : 0;
$tipoEntidad = isset($_GET['tipo_entidad']) ? trim((string) $_GET['tipo_entidad']) : '';

if ($entidadId < 1 || !in_array($tipoEntidad, [CONTACTOS_ENTIDAD_CLIENTE, CONTACTOS_ENTIDAD_PROSPECTO], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Parámetros inválidos']);
    exit;
}

try {
    $contactos = contactos_cliente_listar_con_fallback($pdo, $entidadId, $tipoEntidad);
    echo json_encode(['contactos' => $contactos]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar contactos']);
}
