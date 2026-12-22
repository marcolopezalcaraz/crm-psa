<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();require_once 'includes/AuthMiddleware.php';require_once 'includes/RBACManager.php';require_once 'includes/rbac_config.php';require 'includes/db.php';require_once 'includes/clientes_module.php';
$auth=new AuthMiddleware();$rbac=$auth->getRBAC();$user_id=$auth->getUserId();$user_role=$auth->getUserRole();$user_name=$auth->getUserName();if(!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))){header('Location: unauthorized.php');exit;}
try{$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id)throw new InvalidArgumentException('ID de cliente no válido.');$crm_responsible_scope=CrmVisibility::customerScope($auth);extract(clientes_controller($pdo)->datosEdicion((int)$id,$crm_responsible_scope));}
catch(Throwable $e){header('Location: '.ClienteRoutes::dashboard(['error'=>$e->getMessage()]));exit;}
if($crm_responsible_scope!==null)$gerentes=array_values(array_filter($gerentes??[],fn($u)=>(int)($u['id']??0)===$crm_responsible_scope));
$page_title='Editar Cliente | Russell Bedford Paraguay';$page_description='Editar Cliente - Russell Bedford Paraguay';$page_author='Russell Bedford Paraguay';require dirname(__DIR__,3).'/views/clientes/editar.php';
