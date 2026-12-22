<?php

require_once dirname(__DIR__, 3).'/includes/db.php';
require_once dirname(__DIR__, 3).'/includes/rbac_config.php';
require_once dirname(__DIR__, 3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 3).'/includes/contratos_module.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos_asignaciones.delete');
$user_id = $auth->getUserId();
$user_name = $auth->getUserName();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: '.ContratoRoutes::asignaciones(['error' => 'id_invalido']));
    exit;
}

$repo = new ContratoAsignacionRepository($pdo);
$asignacion = $repo->buscar($id);
if (!$asignacion) {
    header('Location: '.ContratoRoutes::asignaciones(['error' => 'asignacion_no_encontrada']));
    exit;
}
if (!contratos_asignaciones_puede_gestionar_contrato($pdo, (int)$user_id, (string)$user_name, (int)$asignacion['contrato_id'])) {
    http_response_code(403);
    die('Acceso denegado.');
}

$registros = $repo->cantidadRegistros($id);
$mensaje_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        contratos_asignacion_service($pdo)->eliminar($id, (int)$user_id, (string)$user_name);
        header('Location: '.ContratoRoutes::asignaciones(['mensaje' => 'asignacion_eliminada']));
        exit;
    } catch (InvalidArgumentException $e) {
        $mensaje_error = $e->getMessage();
    } catch (Throwable $e) {
        error_log('Error eliminando asignación: '.$e->getMessage());
        $mensaje_error = 'No se pudo eliminar la asignación.';
    }
}

$page_title = 'Eliminar asignación';
require dirname(__DIR__, 3).'/views/contratos/asignacion_eliminar.php';
