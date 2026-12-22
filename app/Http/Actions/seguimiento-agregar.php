<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/seguimientos_module.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();

$current_page = basename(__FILE__);
$required_permissions = getPagePermissions($current_page);

if (!$rbac->hasAnyPermission($required_permissions)) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

$scope=CrmVisibility::responsibleScope($auth);$customerScope=CrmVisibility::customerScope($auth);$catalogos=seguimientos_repository($pdo)->catalogos($scope,$customerScope);$clientes=$catalogos['clientes'];$usuarios=$catalogos['usuarios'];
require dirname(__DIR__,3).'/views/seguimiento/seguimiento-agregar.php';
