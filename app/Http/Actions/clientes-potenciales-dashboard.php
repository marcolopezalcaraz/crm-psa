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

$crm_responsible_scope=CrmVisibility::responsibleScope($auth);
$datosDashboard = prospectos_controller($pdo)->datosDashboard($crm_responsible_scope);
$prospectos = $datosDashboard['prospectos'];
$total_prospectos = $datosDashboard['conteos']['total'];
$prospectos_nuevos = $datosDashboard['conteos']['Nuevo'];
$prospectos_contactados = $datosDashboard['conteos']['Contactado'];
$prospectos_calificados = $datosDashboard['conteos']['Calificado'];
$prospectos_convertidos = $datosDashboard['conteos']['Convertido'];

// Configuración de la página
$page_title = 'Clientes Potenciales | Russell Bedford Paraguay';
$page_description = 'Gestión de Clientes Potenciales - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';
$include_datatables = true;

require dirname(__DIR__,3) . '/views/prospectos/dashboard.php';
