<?php
require_once dirname(__DIR__,3).'/includes/db.php';require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';require_once dirname(__DIR__,3).'/includes/rbac_config.php';require_once dirname(__DIR__,3).'/includes/contratos_module.php';
$auth=new AuthMiddleware();$rbac=$auth->getRBAC();if(!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))){header('Location: unauthorized.php');exit;}
$user_id=$auth->getUserId();$user_role=$auth->getUserRole();$user_name=$auth->getUserName();$mensaje=$_GET['mensaje']??'';
$crm_responsible_scope=CrmVisibility::responsibleScope($auth);
extract(contratos_consultas($pdo)->dashboard($_GET,$crm_responsible_scope),EXTR_SKIP);
require dirname(__DIR__,3).'/views/contratos/dashboard.php';
