<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/crm_flujo_helper.php';
require_once 'includes/prospectos_module.php';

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

$prospecto_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$prospecto_id) {
    header('Location: '.ProspectoRoutes::dashboard());
    exit;
}

$prospectosController = prospectos_controller($pdo);
$crm_responsible_scope=CrmVisibility::responsibleScope($auth);
$customer_scope=CrmVisibility::customerScope($auth);
$datosFormulario = $prospectosController->datosEdicion((int) $prospecto_id,$crm_responsible_scope);
if ($datosFormulario === null) {
    header('Location: '.ProspectoRoutes::dashboard());
    exit;
}
$prospecto = $datosFormulario['prospecto'];
$servicios_existentes = $datosFormulario['servicios_existentes'];
$contactos = $datosFormulario['contactos'];
$servicios = $datosFormulario['servicios'];
$usuarios = $datosFormulario['responsables'];
$ciudades = $datosFormulario['ciudades'];
$entes = $datosFormulario['entes'];
$rubros = $datosFormulario['rubros'];
$clientes_referencia = $datosFormulario['clientes_referencia'];
$usuarios=$crm_responsible_scope===null?$usuarios:array_values(array_filter($usuarios,fn($u)=>(int)($u['id']??0)===$crm_responsible_scope));
$clientes_referencia=$customer_scope===null?$clientes_referencia:array_values(array_filter($clientes_referencia,fn($c)=>CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)($c['id']??0),$customer_scope)));
$usuarios_referidos = $datosFormulario['usuarios_referidos'];

$mensaje_error = '';
$mensaje_exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if($crm_responsible_scope!==null)$_POST['responsable_id']=$crm_responsible_scope;
    $mensaje_error = $prospectosController->procesarEdicion((int) $prospecto_id, $_POST);
}

// Mostrar mensaje de éxito si viene por GET
if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'prospecto_actualizado') {
    $mensaje_exito = 'Prospecto actualizado exitosamente.';
}

$etapa_desde_estado = crm_etapa_prospecto_desde_estado($prospecto['estado']);

// Configuración de la página
$page_title = 'Editar Cliente Potencial | Russell Bedford Paraguay';
$page_description = 'Editar Cliente Potencial - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';

require dirname(__DIR__,3) . '/views/prospectos/editar.php';
