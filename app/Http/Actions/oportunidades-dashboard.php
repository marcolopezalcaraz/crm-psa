<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/oportunidades_module.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();
$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();
if (!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))) { header('Location: '.AuthRoutes::accesoDenegado()); exit; }

$scope=CrmVisibility::responsibleScope($auth);extract(oportunidades_controller($pdo)->datosDashboard($scope));
$puede_enviar_doc_oportunidad = $rbac->hasPermission('oportunidades.edit');
$page_title = 'Oportunidades | Russell Bedford Paraguay';
$page_description = 'Gestión de Oportunidades - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';
$include_datatables = true;
require dirname(__DIR__,3) . '/views/oportunidades/dashboard.php';
