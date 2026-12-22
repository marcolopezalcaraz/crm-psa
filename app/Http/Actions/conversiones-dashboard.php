<?php

require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
require_once dirname(__DIR__, 3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 3).'/includes/rbac_config.php';
require_once dirname(__DIR__, 3).'/includes/db.php';
require_once dirname(__DIR__, 3).'/includes/conversiones_module.php';
require_once dirname(__DIR__, 3).'/app/Auth/AuthRoutes.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();
$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();
if (!$rbac->hasAnyPermission(getPagePermissions('conversiones-dashboard.php'))) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

$repo = conversiones_repository($pdo);
$scope=CrmVisibility::responsibleScope($auth);$conversiones = $repo->listar($scope);
$conversionMetricas = $repo->metricas($conversiones,$scope);
$contratos = $repo->contratos($scope);
$valor_contratos_pyg = $contratos['PYG']['total'];
$valor_contratos_usd = $contratos['USD']['total'];
$cantidad_contratos_pyg = $contratos['PYG']['cantidad'];
$cantidad_contratos_usd = $contratos['USD']['cantidad'];
$tipo_cambio_usd = 7000;
$valor_contratos_usd_pyg = $valor_contratos_usd * $tipo_cambio_usd;
$valor_contratos_total = $valor_contratos_pyg + $valor_contratos_usd_pyg;
$page_title = 'Conversiones - Russell Bedford CRM';
$page_description = 'Conversiones de Prospectos a Clientes - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';
$include_datatables = true;

require dirname(__DIR__, 3).'/views/conversiones/conversiones-dashboard.php';
