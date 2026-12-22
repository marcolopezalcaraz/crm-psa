<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/config.php';
require_once 'includes/oportunidades_module.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();
$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();

if (!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

$mensaje_error = '';
$mensaje_exito = '';
$scope=CrmVisibility::responsibleScope($auth);
$customer_scope=CrmVisibility::customerScope($auth);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if($scope!==null)$_POST['responsable_id']=$scope;
        oportunidades_controller($pdo)->crear($_POST, $_FILES, (int) $user_id);
        $mensaje_exito = 'Oportunidad creada exitosamente.';
        header('Refresh: 2; URL='.OportunidadRoutes::dashboard());
    } catch (Throwable $e) {
        $mensaje_error = str_starts_with($e->getMessage(), 'Error:') ? $e->getMessage() : 'Error: ' . $e->getMessage();
    }
}

try {
    extract(oportunidades_controller($pdo)->datosAlta());
    if($scope!==null){$usuarios=array_values(array_filter($usuarios??[],fn($u)=>(int)($u['id']??0)===$scope));$prospectos=array_values(array_filter($prospectos??[],fn($p)=>CrmVisibility::canAccessResponsibleRecord($pdo,'prospecto',(int)($p['id']??0),$scope)));}
    if($customer_scope!==null)$clientes=array_values(array_filter($clientes??[],fn($c)=>CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)($c['id']??0),$customer_scope)));
} catch (PDOException $e) {
    $mensaje_error = 'Error al cargar datos: ' . $e->getMessage();
}

$page_title = 'Agregar Oportunidad | Russell Bedford Paraguay';
$page_description = 'Agregar Nueva Oportunidad - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';
require dirname(__DIR__,3) . '/views/oportunidades/agregar.php';
