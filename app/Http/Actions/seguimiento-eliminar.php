<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/seguimientos_module.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();
$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();

if (!$rbac->hasAnyPermission(getActionPermissions('seguimiento_eliminar'))) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

$seguimiento_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$seguimiento_id) {
    $_SESSION['error'] = 'ID de seguimiento no válido.';
    header('Location: '.SeguimientoRoutes::dashboard());
    exit;
}

$scope=CrmVisibility::responsibleScope($auth);$seguimiento = seguimientos_repository($pdo)->detalle($seguimiento_id,$scope);
if (!$seguimiento) {
    $_SESSION['error'] = 'Seguimiento no encontrado.';
    header('Location: '.SeguimientoRoutes::dashboard());
    exit;
}

if (SeguimientoService::estaCerrado($seguimiento)) {
    $_SESSION['error'] = 'El seguimiento ya está cerrado y no puede eliminarse.';
    header('Location: '.SeguimientoRoutes::ver((int)$seguimiento_id));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        seguimientos_service($pdo)->eliminar($seguimiento_id);
        $_SESSION['success'] = 'Seguimiento eliminado exitosamente.';
    } catch (InvalidArgumentException $error) {
        $_SESSION['error'] = $error->getMessage();
    } catch (Throwable $error) {
        error_log($error->getMessage());
        $_SESSION['error'] = 'No se pudo eliminar el seguimiento.';
    }
    header('Location: '.SeguimientoRoutes::dashboard());
    exit;
}

require dirname(__DIR__,3).'/views/seguimiento/seguimiento-eliminar.php';
