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

$mensaje_error = '';
$mensaje_exito = '';
$prospectosController = prospectos_controller($pdo);
$scope=CrmVisibility::responsibleScope($auth);
$customer_scope=CrmVisibility::customerScope($auth);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if($scope!==null)$_POST['responsable_id']=$scope;
    $mensaje_error = $prospectosController->procesarAlta($_POST);
}

// Mostrar mensaje de éxito si viene por GET
if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'prospecto_agregado') {
    $mensaje_exito = 'Prospecto agregado exitosamente.';
}

$datosFormulario = $prospectosController->datosAlta();
$servicios = $datosFormulario['servicios'];
$responsables = $datosFormulario['responsables'];
if($scope!==null)$responsables=array_values(array_filter($responsables,fn($u)=>(int)($u['id']??0)===$scope));
$ciudades = $datosFormulario['ciudades'];
$entes = $datosFormulario['entes'];
$rubros = $datosFormulario['rubros'];
$clientes_referencia = $datosFormulario['clientes_referencia'];
$clientes_referencia=$customer_scope===null?$clientes_referencia:array_values(array_filter($clientes_referencia,fn($c)=>CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)($c['id']??0),$customer_scope)));
$usuarios_referidos = $datosFormulario['usuarios_referidos'];
$prospecto_id = 0;
$prospecto = [
    'ruc'=>'', 'empresa'=>'', 'ente_id'=>null, 'rubro_id'=>null, 'email'=>'', 'telefono'=>'',
    'ciudad'=>'', 'direccion'=>'', 'fuente_contacto'=>'', 'empresa_referida'=>'',
    'fecha_contacto'=>date('Y-m-d'), 'estado'=>'Nuevo', 'probabilidad_conversion'=>0,
    'valor_estimado'=>null, 'notas'=>'', 'resumen'=>'', 'recomendacion'=>'',
    'fecha_proximo_contacto'=>null, 'prioridad'=>'Media', 'responsable_id'=>null,
];
$usuarios = $responsables;
$contactos = [];
$servicios_existentes = [];
$etapa_desde_estado = crm_etapa_prospecto_desde_estado('Nuevo');

// Configuración de la página
$page_title = 'Agregar Cliente Potencial | Russell Bedford Paraguay';
$page_description = 'Agregar Cliente Potencial - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';

require dirname(__DIR__,3) . '/views/prospectos/agregar.php';
