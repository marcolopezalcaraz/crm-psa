<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__,3) . '/includes/db.php';
if (!defined('CONTACTOS_ENTIDAD_PROSPECTO')) {
    require_once dirname(__DIR__,3) . '/includes/contactos_cliente_helper.php';
}
require_once dirname(__DIR__,3) . '/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3) . '/includes/RBACManager.php';
require_once dirname(__DIR__,3) . '/includes/rbac_config.php';
require_once dirname(__DIR__,3) . '/includes/crm_flujo_helper.php';
require_once dirname(__DIR__,3) . '/includes/prospectos_module.php';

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
$crm_responsible_scope=CrmVisibility::responsibleScope($auth);
$datosDetalle = $prospecto_id ? prospectos_controller($pdo)->datosDetalle((int) $prospecto_id,$crm_responsible_scope) : null;
if ($datosDetalle === null) {
    header('Location: '.ProspectoRoutes::dashboard());
    exit;
}
$prospecto = $datosDetalle['prospecto'];
$contactos = $datosDetalle['contactos'];
$servicios_prospecto = $datosDetalle['servicios_prospecto'];
$responsable_nombre = $prospecto['responsable_nombre'] ?? '';

// Configuración de la página
$page_title = 'Ver Cliente Potencial | Russell Bedford Paraguay';
$page_description = 'Ver Cliente Potencial - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';

require dirname(__DIR__,3) . '/views/prospectos/ver.php';
