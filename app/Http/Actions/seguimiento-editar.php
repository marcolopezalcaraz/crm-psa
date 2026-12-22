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

// Verificar que se proporcionó un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID de seguimiento no válido.";
    header('Location: '.SeguimientoRoutes::dashboard());
    exit();
}

$seguimiento_id=(int)$_GET['id'];$scope=CrmVisibility::responsibleScope($auth);$repo=seguimientos_repository($pdo);$seguimiento=$repo->buscar($seguimiento_id,$scope);

if (!$seguimiento) {
    $_SESSION['error'] = "Seguimiento no encontrado.";
    header('Location: '.SeguimientoRoutes::dashboard());
    exit();
}

if (SeguimientoService::estaCerrado($seguimiento)) {
    $_SESSION['error'] = 'El seguimiento ya está cerrado y solo puede consultarse.';
    header('Location: '.SeguimientoRoutes::ver($seguimiento_id));
    exit;
}

// Obtener clientes para el select
$catalogos=$repo->catalogos($scope,CrmVisibility::customerScope($auth));$clientes=$catalogos['clientes'];

// Obtener usuarios (agentes) para el select - CORREGIDO: usuarios -> users
$usuarios=$catalogos['usuarios'];
require dirname(__DIR__,3).'/views/seguimiento/seguimiento-editar.php';
