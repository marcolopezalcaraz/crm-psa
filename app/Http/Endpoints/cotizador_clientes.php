<?php

header('Content-Type: application/json; charset=utf-8');

require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/cotizador_module.php';

$auth = new AuthMiddleware();
if (!$auth->isAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$busqueda = trim((string) ($_GET['search'] ?? ''));
if (mb_strlen($busqueda) < 2) {
    echo json_encode([]);
    exit;
}

try {
    $scope=CrmVisibility::customerScope($auth);
    echo json_encode(
        cotizador_repository($pdo)->buscarEntidadesCotizables($busqueda,20,$scope),
        JSON_UNESCAPED_UNICODE
    );
} catch (Throwable $e) {
    error_log('Cotizador clientes: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'No se pudieron buscar los clientes']);
}
