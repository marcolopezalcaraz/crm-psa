<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';require_once dirname(__DIR__,3).'/includes/rbac_config.php';require_once dirname(__DIR__,3).'/includes/db.php';require_once dirname(__DIR__,3).'/includes/contratos_module.php';
$auth=new AuthMiddleware();$rbac=$auth->getRBAC();$user_id=$auth->getUserId();$user_role=$auth->getUserRole();$user_name=$auth->getUserName();if(!$rbac->hasPermission('contratos.view')){header('Location: '.AuthRoutes::accesoDenegado());exit;}
$page_title='Estadísticas de Contratos | Russell Bedford Paraguay';
$scope=CrmVisibility::responsibleScope($auth);$repo=contratos_estadisticas_repository($pdo);$stats_pyg=$repo->porMoneda('PYG',$scope);$stats_usd=$repo->porMoneda('USD',$scope);$stats_por_ejercicio=$repo->porEjercicio($scope);$top_clientes_pyg=$repo->topClientes('PYG',$scope);$top_clientes_usd=$repo->topClientes('USD',$scope);$servicios_por_moneda=$repo->serviciosPorMoneda($scope);
require dirname(__DIR__,3).'/views/contratos/estadisticas.php';
