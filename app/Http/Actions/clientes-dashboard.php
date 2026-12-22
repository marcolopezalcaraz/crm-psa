<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';require_once 'includes/RBACManager.php';require_once 'includes/rbac_config.php';require 'includes/db.php';require_once 'includes/clientes_module.php';
$auth=new AuthMiddleware();$rbac=$auth->getRBAC();$user_id=$auth->getUserId();$user_role=$auth->getUserRole();$user_name=$auth->getUserName();
if(!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))){header('Location: unauthorized.php');exit;}
$crm_responsible_scope=CrmVisibility::customerScope($auth);extract(clientes_controller($pdo)->datosDashboard($crm_responsible_scope));
$page_title='Clientes | Russell Bedford Paraguay';$page_description='Gestión de Clientes - Russell Bedford Paraguay';$page_author='Russell Bedford Paraguay';$include_datatables=true;
require dirname(__DIR__,3).'/views/clientes/dashboard.php';
