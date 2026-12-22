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

if (!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))) {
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

require dirname(__DIR__,3).'/views/seguimiento/seguimiento-ver.php';
